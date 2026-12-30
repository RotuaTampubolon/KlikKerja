<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Hal-hal yang harus jelas bagi Pencari Kerja, dari mengisi profil sampai menunggu keputusan.
class PencariKerjaTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private User $pencari;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->pencari = User::factory()->seeker()->identityVerified()->create();
        $this->pencari->seekerProfile()->create(['summary' => 'Teliti']);
    }

    private function lamar(JobPosting $job, ApplicationStatus $status = ApplicationStatus::Seen): Application
    {
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $this->pencari->seekerProfile->id]);
        $lamaran->forceFill(['status' => $status])->save();

        return $lamaran;
    }

    private function dokumen(TestResponse $halaman): \DOMDocument
    {
        $dokumen = new \DOMDocument;
        @$dokumen->loadHTML('<?xml encoding="utf-8"?>'.$halaman->getContent());

        return $dokumen;
    }

    private function nilaiIsian(TestResponse $halaman, string $id): string
    {
        return $this->dokumen($halaman)->getElementById($id)->getAttribute('value');
    }

    // Kunci form pengalaman yang sedang terbuka di halaman profil.
    private function formTerbuka(TestResponse $halaman): array
    {
        $terbuka = (new \DOMXPath($this->dokumen($halaman)))->query('//details[@data-form][@open]');

        return array_map(fn ($form) => $form->getAttribute('data-form'), iterator_to_array($terbuka));
    }

    public function test_isian_pengalaman_yang_ditolak_hanya_kembali_ke_form_asalnya(): void
    {
        $supir = $this->pencari->seekerProfile->workExperiences()->create(['title' => 'Supir']);
        $this->pencari->seekerProfile->workExperiences()->create(['title' => 'Kasir']);
        $besok = now()->addDay()->toDateString();
        $this->actingAs($this->pencari)->followingRedirects()->from('/profil');

        $halaman = $this->post(route('experience.store'), ['form_pengalaman' => 'baru', 'title' => 'Isian Ditolak', 'started_at' => $besok]);
        $this->assertSame('Isian Ditolak', $this->nilaiIsian($halaman, 'experience-title-new'));
        $this->assertSame('Supir', $this->nilaiIsian($halaman, 'experience-title-'.$supir->id));
        $this->assertSame(['baru'], $this->formTerbuka($halaman));

        $halaman = $this->followingRedirects()->from('/profil')->put(route('experience.update', $supir), ['form_pengalaman' => (string) $supir->id, 'title' => 'Supir Truk', 'started_at' => $besok]);
        $this->assertSame('Supir Truk', $this->nilaiIsian($halaman, 'experience-title-'.$supir->id));
        $this->assertSame('', $this->nilaiIsian($halaman, 'experience-title-new'));
        $this->assertSame([(string) $supir->id], $this->formTerbuka($halaman));

        $halaman = $this->get('/profil')->assertDontSee('Supir Truk')->assertDontSee('? -');
        $this->assertSame([], $this->formTerbuka($halaman));
    }

    public function test_form_tambah_pengalaman_kosong_walau_sudah_punya_pengalaman(): void
    {
        $this->pencari->seekerProfile->workExperiences()->create(['title' => 'Supir']);

        $this->assertSame('', $this->nilaiIsian($this->actingAs($this->pencari)->get('/profil'), 'experience-title-new'));
    }

    public function test_pemberi_kerja_membaca_uraian_pengalaman_pelamar(): void
    {
        $this->pencari->seekerProfile->workExperiences()->create(['title' => 'Kuli', 'description' => 'Mengangkat semen di gudang.']);
        $job = $this->buatLowongan();
        $this->lamar($job);

        $this->actingAs($job->user)->get(route('applicants.index', $job))->assertSee('Mengangkat semen di gudang.');
    }

    public function test_pelamar_diperingatkan_kalau_admin_menurunkan_lowongannya(): void
    {
        $job = $this->buatLowongan();
        $lamaran = $this->lamar($job, ApplicationStatus::Accepted);
        $this->actingAs($this->pencari);
        $alamat = [route('applications.index'), route('applications.show', $lamaran), route('applications.contact.seeker', $lamaran)];

        foreach ($alamat as $url) {
            $this->get($url)->assertOk()->assertDontSee('diturunkan Admin');
        }

        $job->update(['is_hidden' => true]);
        foreach ($alamat as $url) {
            $this->get($url)->assertOk()->assertSee('diturunkan Admin');
        }
    }

    public function test_pelamar_yang_menunggu_tahu_lowongannya_sudah_tutup_atau_lewat(): void
    {
        $tutup = $this->lamar($this->buatLowongan(['status' => 'closed']));
        $lewat = $this->lamar($this->buatLowongan(['work_date' => now()->subDay()->toDateString()]));
        $aktif = $this->lamar($this->buatLowongan());
        $diterima = $this->lamar($this->buatLowongan(['status' => 'closed']), ApplicationStatus::Accepted);
        $this->actingAs($this->pencari);

        $this->get(route('applications.show', $tutup))->assertSee('Lowongan sudah ditutup');
        $this->get(route('applications.show', $lewat))->assertSee('Tanggal kerja sudah lewat');
        foreach ([$aktif, $diterima] as $lamaran) {
            $this->get(route('applications.show', $lamaran))
                ->assertDontSee('Lowongan sudah ditutup')->assertDontSee('Tanggal kerja sudah lewat');
        }

        $isi = $this->get(route('applications.index'))->getContent();
        $this->assertSame(1, substr_count($isi, 'Lowongan sudah ditutup'));
        $this->assertSame(1, substr_count($isi, 'Tanggal kerja sudah lewat'));
    }

    public function test_jadwal_kerja_tampil_di_daftar_lamaran_dan_kontak(): void
    {
        $job = $this->buatLowongan();
        $lamaran = $this->lamar($job, ApplicationStatus::Accepted);
        $jadwal = $job->workDateLabel().', '.$job->workTimeLabel();

        $this->actingAs($this->pencari)->get(route('applications.index'))->assertSee($jadwal);
        $this->get(route('applications.contact.seeker', $lamaran))->assertSee($jadwal);
    }

    public function test_profil_kosong_diingatkan_sebelum_melamar_tetapi_tetap_boleh(): void
    {
        $url = route('job-postings.public.show', $job = $this->buatLowongan());
        $this->actingAs($this->pencari)->get($url)->assertDontSee('Profil Anda masih kosong');

        $this->pencari->seekerProfile->update(['summary' => null]);
        $this->actingAs($this->pencari->fresh())->get($url)
            ->assertSee('Profil Anda masih kosong')
            ->assertSee('Lamar pekerjaan ini');
        $this->post(route('applications.store', $job))->assertRedirect(route('applications.index'));
    }

    public function test_mulai_paling_dekat_menandai_yang_sudah_dilamar(): void
    {
        $this->actingAs($this->pencari);
        $job = $this->buatLowongan();
        $this->assertSame(0, substr_count($this->get('/')->getContent(), 'Dilamar'));

        $this->lamar($job);
        // Sekali di "Lowongan terbaru", sekali di "Mulai paling dekat".
        $this->assertSame(2, substr_count($this->get('/')->getContent(), 'Dilamar'));
    }
}
