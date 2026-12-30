<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Admin;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\UserSanction;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Akibat dari tindakan Admin, dan hal-hal yang harus jelas di halaman Admin.
class PengelolaanAdminTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
    }

    private function sanksi(User $user, string $jenis, mixed $sampai = null): void
    {
        $sanksi = new UserSanction(['type' => $jenis, 'reason' => 'Uji', 'expires_at' => $sampai]);
        $sanksi->admin_id = $this->admin->id;
        $user->sanctions()->save($sanksi);
    }

    private function pencari(): User
    {
        $pencari = User::factory()->seeker()->identityVerified()->create();
        $pencari->seekerProfile()->create([]);

        return $pencari;
    }

    private function sebagaiAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    private function assertLowonganTampil(bool $tampil, JobPosting $job): void
    {
        $alamat = route('job-postings.public.show', $job);
        $daftar = $this->get(route('job-postings.public.index'))->assertOk();
        $tampil ? $daftar->assertSee($alamat) : $daftar->assertDontSee($alamat);

        $this->get($alamat)->assertStatus($tampil ? 200 : 404);
        $this->getJson(route('api.jobs.show', $job))->assertStatus($tampil ? 200 : 404);
        $this->assertSame($tampil, $this->pencari()->can('create', [Application::class, $job]));
    }

    public function test_lowongan_akun_yang_diblokir_berhenti_tampil_sampai_dipulihkan(): void
    {
        $job = $this->buatLowongan();
        $this->assertLowonganTampil(true, $job);

        $this->sanksi($job->user, 'warning');
        $this->assertLowonganTampil(true, $job);

        $this->sanksi($job->user, 'ban');
        $this->sanksi($job->user, 'warning');
        $this->assertLowonganTampil(false, $job);

        $this->sanksi($job->user, 'restoration');
        $this->assertLowonganTampil(true, $job);
    }

    public function test_lowongan_tampil_lagi_setelah_masa_penangguhan_habis(): void
    {
        $job = $this->buatLowongan(['work_date' => now()->addDays(30)->toDateString()]);
        $this->sanksi($job->user, 'suspension', now()->addDays(3));
        $this->assertLowonganTampil(false, $job);

        $this->travel(4)->days();
        $this->assertLowonganTampil(true, $job);
    }

    // Aturan di database harus sama dengan aturan yang dipakai saat login.
    public function test_scope_dibatasi_sama_dengan_current_restriction(): void
    {
        foreach ([[], [['ban']], [['ban'], ['restoration']], [['suspension', now()->addDay()]], [['suspension', now()->subDay()]], [['suspension']],
            [['ban'], ['suspension', now()->subDay()]], [['warning']], [['restoration'], ['ban'], ['warning']]] as $riwayat) {
            $user = User::factory()->create();
            foreach ($riwayat as $sanksi) {
                $this->sanksi($user, ...$sanksi);
            }

            $this->assertSame($user->currentRestriction() !== null, User::dibatasi()->whereKey($user->id)->exists(), json_encode($riwayat));
        }
    }

    public function test_pelamar_yang_diblokir_ditandai_dan_tidak_bisa_diterima(): void
    {
        $job = $this->buatLowongan();
        $pelamar = $this->pencari();
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pelamar->seekerProfile->id]);
        $this->actingAs($job->user)->get(route('applicants.index', $job))->assertDontSee('Akun dibatasi')->assertSee('Terima pelamar ini?');

        $this->sanksi($pelamar, 'ban');
        $this->get(route('applicants.index', $job))->assertSee('Akun dibatasi')->assertDontSee('Terima pelamar ini?')->assertSee('Tolak pelamar ini?');
        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'accepted'])->assertSessionHasErrors('status');
        $this->assertSame(ApplicationStatus::Seen, $lamaran->fresh()->status);

        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'rejected']);
        $this->assertSame(ApplicationStatus::Rejected, $lamaran->fresh()->status);
    }

    public function test_pelamar_diperingatkan_kalau_akun_pemilik_lowongan_dibatasi(): void
    {
        $job = $this->buatLowongan();
        $pelamar = $this->pencari();
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pelamar->seekerProfile->id]);
        $lamaran->forceFill(['status' => ApplicationStatus::Accepted])->save();
        $halaman = [route('applications.index'), route('applications.show', $lamaran), route('applications.contact.seeker', $lamaran)];
        $this->actingAs($pelamar);

        foreach ($halaman as $url) {
            $this->get($url)->assertOk()->assertDontSee('dibatasi Admin');
        }

        $this->sanksi($job->user, 'ban');

        foreach ($halaman as $url) {
            $this->get($url)->assertOk()->assertSee('Akun pemberi kerja dibatasi Admin');
        }
    }

    public function test_pesan_verifikasi_tampil_sekali(): void
    {
        $this->sebagaiAdmin();
        $pengajuan = Verification::forceCreate(['user_id' => User::factory()->seeker()->create()->id, 'phone_number' => '6281200000000', 'ktp_path' => 'ktp.jpg', 'selfie_path' => 'selfie.jpg', 'submitted_at' => now()]);

        $setujui = fn () => $this->followingRedirects()->post(route('admin.verifikasi.setujui', $pengajuan))->assertOk()->getContent();

        $this->assertSame(1, substr_count($setujui(), 'Pengajuan disetujui.'));
        $this->assertSame(1, substr_count($setujui(), 'sudah disetujui sebelumnya'));
    }

    public function test_pesan_gagal_memakai_bahasa_indonesia(): void
    {
        $this->actingAs($this->pencari())->post(route('support-tickets.store'), [])
            ->assertSessionHasErrors(['subject' => 'Subjek wajib diisi.', 'message' => 'Pesan wajib diisi.']);
        $this->sebagaiAdmin()->post(route('admin.contents.store'), ['type' => 'faq', 'title' => str_repeat('a', 151), 'body' => 'Isi', 'sort_order' => -1])
            ->assertSessionHasErrors(['title' => 'Judul maksimal 150 karakter.', 'sort_order' => 'Urutan minimal 0.']);
        $this->post(route('admin.job-postings.hide', $this->buatLowongan()), ['reason' => 'x'])
            ->assertSessionHasErrors(['reason' => 'Alasan minimal 3 karakter.']);
    }

    // Semua aturan bawaan Laravel punya terjemahan, supaya "validation.xxx" tidak pernah tampil.
    public function test_semua_pesan_validasi_bawaan_punya_terjemahan(): void
    {
        $bawaan = require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php');
        $kita = require lang_path('id/validation.php');

        foreach (['custom', 'attributes'] as $bukanAturan) {
            unset($bawaan[$bukanAturan], $kita[$bukanAturan]);
        }

        $this->assertSame([], array_diff(array_keys(Arr::dot($bawaan)), array_keys(Arr::dot($kita))));
        $this->assertSame('Email harus berupa alamat email yang benar.', Validator::make(['email' => 'x'], ['email' => 'email'])->errors()->first());
    }

    private function isiTextarea(string $html): array
    {
        $dokumen = new \DOMDocument;
        @$dokumen->loadHTML('<?xml encoding="utf-8"?>'.$html);
        $isi = [];
        foreach ($dokumen->getElementsByTagName('textarea') as $textarea) {
            $isi[$textarea->getAttribute('id')] = trim($textarea->textContent);
        }

        return array_filter($isi);
    }

    public function test_alasan_yang_ditolak_hanya_kembali_ke_form_asalnya(): void
    {
        $user = $this->pencari();
        $this->sebagaiAdmin();

        $halaman = $this->followingRedirects()->from(route('admin.users.show', $user))
            ->post(route('admin.users.suspend', $user), ['form' => 'suspend', 'reason' => 'Sering batal', 'days' => 999])->getContent();
        $this->assertSame(['suspend-reason' => 'Sering batal'], $this->isiTextarea($halaman));

        $laporan = $this->laporan($this->buatLowongan());
        foreach ([
            'hide' => route('admin.job-postings.hide', $laporan->reportable),
            'unpublish' => route('admin.job-postings.unpublish', $laporan->reportable),
            'close' => route('admin.reports.close', $laporan),
        ] as $form => $url) {
            $halaman = $this->followingRedirects()->from(route('admin.reports.show', $laporan))->post($url, ['form' => $form, 'reason' => 'x'])->getContent();
            $this->assertSame(["{$form}-reason" => 'x'], $this->isiTextarea($halaman));
        }
    }

    private function laporan(JobPosting $job, string $prioritas = 'normal', string $status = 'pending', int $hariLalu = 0): Report
    {
        $laporan = $job->reports()->create(['user_id' => User::factory()->seeker()->create()->id, 'reason' => 'other', 'priority' => $prioritas, 'status' => $status]);
        $laporan->forceFill(['created_at' => now()->subDays($hariLalu)])->save();

        return $laporan->fresh();
    }

    public function test_laporan_mendesak_dan_menunggu_ada_di_atas_yang_selesai(): void
    {
        $job = $this->buatLowongan();
        $selesai = $this->laporan($job, 'high', 'closed');
        $biasa = $this->laporan($job, hariLalu: 1);
        $mendesak = $this->laporan($job, 'high', hariLalu: 5);

        $this->sebagaiAdmin()->get(route('admin.reports.index'))
            ->assertSeeInOrder(array_map(fn ($laporan) => route('admin.reports.show', $laporan), [$mendesak, $biasa, $selesai]));
    }

    public function test_hapus_publikasi_meminta_konfirmasi(): void
    {
        $this->sebagaiAdmin()->get(route('admin.job-postings.show', $this->buatLowongan()))
            ->assertSee('Publikasi yang dihapus tidak bisa dipulihkan.');
    }

    public function test_daftar_pengguna_menandai_dan_menyaring_akun_yang_dibatasi(): void
    {
        [$bebas, $diblokir] = [$this->pencari(), $this->pencari()];
        $this->sebagaiAdmin()->get(route('admin.users.index'))->assertDontSee('Akun dibatasi');

        $this->sanksi($diblokir, 'ban');
        $this->get(route('admin.users.index'))->assertSee('Akun dibatasi')->assertSee($bebas->email);
        $this->get(route('admin.users.index', ['tampilan' => 'dibatasi']))->assertSee($diblokir->email)->assertDontSee($bebas->email);
    }

    public function test_alasan_menutup_laporan_dan_membatasi_kontak_bisa_dibaca_lagi(): void
    {
        $laporan = $this->laporan($this->buatLowongan());
        $user = $this->pencari();
        $this->sebagaiAdmin();

        $this->post(route('admin.reports.close', $laporan), ['reason' => 'Upah sudah diperbaiki']);
        $this->get(route('admin.reports.show', $laporan))->assertSee('Upah sudah diperbaiki')->assertSee('Admin Uji');

        $this->post(route('admin.users.contact-restriction', $user), ['reason' => 'Menyebar nomor orang']);
        $this->get(route('admin.users.show', $user))->assertSee('Menyebar nomor orang');
        $this->post(route('admin.users.contact-restriction', $user), ['reason' => 'Sudah minta maaf']);
        $this->get(route('admin.users.show', $user))->assertDontSee('Menyebar nomor orang');
    }

    public function test_pesan_hasil_tindakan_tampil_sekali_dan_tiket_punya_tanggal(): void
    {
        $tiket = SupportTicket::create(['user_id' => $this->pencari()->id, 'subject' => 'Tidak bisa masuk', 'message' => 'Tolong']);
        $this->sebagaiAdmin();

        $halaman = $this->followingRedirects()->from(route('admin.tickets.show', $tiket))->patch(route('admin.tickets.update', $tiket), ['status' => 'in_progress']);
        $this->assertSame(1, substr_count($halaman->getContent(), 'Tiket diperbarui.'));

        $halaman = $this->followingRedirects()->post(route('admin.contents.store'), ['type' => 'faq', 'title' => 'Judul', 'body' => 'Isi']);
        $this->assertSame(1, substr_count($halaman->getContent(), 'Konten ditambahkan.'));

        $this->get(route('admin.tickets.index'))->assertSee($tiket->created_at->translatedFormat('j M Y'));
    }

    public static function alamatAneh(): array
    {
        return array_map(fn ($url) => [$url], [
            '/lowongan?q[]=1&category[]=1&region[]=1&job_type[]=1',
            '/admin/pengguna?q[]=1&tampilan[]=1', '/admin/lowongan?q[]=1&tampilan[]=1',
            '/admin/tiket?status[]=1', '/admin/konten?type[]=1', '/admin/verifikasi?status[]=1',
        ]);
    }

    #[DataProvider('alamatAneh')]
    public function test_pencarian_dengan_isian_aneh_tidak_membuat_halaman_error(string $url): void
    {
        if (str_starts_with($url, '/admin')) {
            $this->sebagaiAdmin();
        }

        $this->get($url)->assertOk();
    }

    public function test_detail_laporan_menautkan_pemilik_pelapor_dan_lowongan(): void
    {
        $job = $this->buatLowongan();
        $laporan = $this->laporkan($job);

        $this->sebagaiAdmin()->get(route('admin.reports.show', $laporan))
            ->assertSee('Pemilik lowongan')
            ->assertSee('href="'.route('admin.users.show', $job->user).'"', false)
            ->assertSee('href="'.route('admin.users.show', $laporan->user).'"', false)
            ->assertSee('href="'.route('admin.job-postings.show', $job).'"', false);
    }

    public function test_menurunkan_lowongan_mengingatkan_laporan_yang_belum_ditutup(): void
    {
        $job = $this->buatLowongan();
        $laporan = $this->laporkan($job);
        $ingat = 'Tindakan moderasi berhasil disimpan. Jangan lupa tutup laporannya, masih ada 1 yang terbuka.';
        $biasa = 'Tindakan moderasi berhasil disimpan.';

        $this->sebagaiAdmin();
        $this->post(route('admin.job-postings.hide', $job), ['reason' => 'Dicek dulu'])->assertSessionHas('success', $ingat);
        $this->post(route('admin.job-postings.restore', $job), ['reason' => 'Ternyata aman'])->assertSessionHas('success', $biasa);

        $this->post(route('admin.reports.close', $laporan), ['reason' => 'Sudah selesai']);
        $this->post(route('admin.job-postings.unpublish', $job), ['reason' => 'Penipuan'])->assertSessionHas('success', $biasa);
    }

    public function test_formulir_sanksi_terlipat_dan_terbuka_kalau_isiannya_ditolak(): void
    {
        $alamat = route('admin.users.show', $this->pencari());
        $terbuka = fn (string $isi) => preg_match_all('~<details[^>]*\sopen~', $isi);

        $isi = $this->sebagaiAdmin()->get($alamat)->assertOk()->getContent();
        $this->assertSame(4, substr_count($isi, '<details'));
        $this->assertSame(0, $terbuka($isi));

        $isi = $this->from($alamat)->followingRedirects()->post("{$alamat}/blokir", ['form' => 'ban', 'reason' => ''])->assertOk()->getContent();
        $this->assertSame(1, $terbuka($isi));
        $this->assertStringContainsString('ban-reason-error', $isi);
    }

    public function test_riwayat_moderasi_menautkan_lowongannya(): void
    {
        $job = $this->buatLowongan();
        $this->sebagaiAdmin()->post(route('admin.job-postings.hide', $job), ['reason' => 'Dicek dulu']);

        $this->get(route('admin.moderations.index'))->assertSee('href="'.route('admin.job-postings.show', $job).'"', false);
    }

    private function laporkan(JobPosting $job): Report
    {
        return $job->reports()->create(['user_id' => $this->pencari()->id, 'reason' => 'fraud', 'priority' => 'normal', 'status' => 'pending']);
    }
}
