<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Admin;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

// Hal-hal yang harus benar bagi Pemberi Kerja, dari memasang lowongan sampai memilih pelamar.
class PemberiKerjaTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function lamaran(JobPosting $job, ApplicationStatus $status = ApplicationStatus::Seen): Application
    {
        $pencari = User::factory()->seeker()->identityVerified()->create();
        $lamaran = Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pencari->seekerProfile()->create([])->id]);
        $lamaran->forceFill(['status' => $status])->save();

        return $lamaran;
    }

    // Isian formulir yang sah, diambil dari lowongan yang sudah ada.
    private function isian(JobPosting $job, array $ubah = []): array
    {
        return [
            ...collect($job->getAttributes())->except(['id', 'user_id', 'slug', 'is_hidden', 'status', 'created_at', 'updated_at'])->all(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            ...$ubah,
        ];
    }

    public static function isianDiLuarBatas(): array
    {
        return [
            'judul hanya simbol' => ['title', '!!!', 'Judul harus memuat huruf atau angka.'],
            'judul kosong' => ['title', '', 'Judul wajib diisi.'],
            'pekerja terlalu banyak' => ['worker_count', 1001, 'Jumlah pekerja maksimal 1.000 orang.'],
            'upah terlalu besar' => ['wage', 1000000001, 'Upah maksimal Rp1.000.000.000.'],
            'deskripsi terlalu panjang' => ['description', str_repeat('a', 5001), 'Deskripsi maksimal 5000 karakter.'],
            'persyaratan terlalu panjang' => ['requirements', str_repeat('a', 5001), 'Persyaratan maksimal 5000 karakter.'],
            'detail lokasi terlalu panjang' => ['location_detail', str_repeat('a', 1001), 'Detail lokasi maksimal 1000 karakter.'],
        ];
    }

    #[DataProvider('isianDiLuarBatas')]
    public function test_isian_di_luar_batas_ditolak_dengan_pesan_yang_jelas(string $kolom, mixed $nilai, string $pesan): void
    {
        $job = $this->buatLowongan();

        $this->actingAs($job->user)->post(route('job-postings.store'), $this->isian($job, [$kolom => $nilai]))
            ->assertSessionHasErrors([$kolom => $pesan]);
        $this->assertSame(1, JobPosting::count());
    }

    public function test_isian_tepat_di_batas_diterima(): void
    {
        $job = $this->buatLowongan();

        $this->actingAs($job->user)->post(route('job-postings.store'), $this->isian($job, [
            'title' => '24!', 'worker_count' => 1000, 'wage' => 1000000000,
            'description' => str_repeat('a', 5000), 'requirements' => str_repeat('a', 5000), 'location_detail' => str_repeat('a', 1000),
        ]))->assertSessionHasNoErrors();
        $this->assertSame(2, JobPosting::count());
    }

    public static function lowonganTidakBisaMenerima(): array
    {
        return [
            'disembunyikan Admin' => [['is_hidden' => true], 'Lowongan ini diturunkan Admin'],
            'publikasi dihapus Admin' => [['is_hidden' => true, 'status' => 'unpublished'], 'Lowongan ini diturunkan Admin'],
            'tanggal lewat' => [['work_date' => '2020-01-01'], 'Tanggal kerja sudah lewat'],
        ];
    }

    #[DataProvider('lowonganTidakBisaMenerima')]
    public function test_pelamar_tidak_bisa_diterima_tetapi_masih_bisa_ditolak(array $isi, string $pesan): void
    {
        $job = $this->buatLowongan($isi);
        $lamaran = $this->lamaran($job);
        $this->actingAs($job->user);

        $this->get(route('applicants.index', $job))->assertSee($pesan)->assertDontSee('Terima pelamar ini?')->assertSee('Tolak pelamar ini?');

        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'accepted'])
            ->assertSessionHasErrors(['status' => $pesan.', jadi pelamar tidak bisa diterima.']);
        $this->assertSame(ApplicationStatus::Seen, $lamaran->fresh()->status);

        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'rejected']);
        $this->assertSame(ApplicationStatus::Rejected, $lamaran->fresh()->status);
    }

    public function test_pelamar_tidak_bisa_diterima_melebihi_kebutuhan_sampai_jumlahnya_dinaikkan(): void
    {
        $job = $this->buatLowongan();
        [$pertama, $kedua] = [$this->lamaran($job), $this->lamaran($job)];
        $this->actingAs($job->user);

        $this->patch(route('applicants.update', [$job, $pertama]), ['status' => 'accepted'])->assertSessionHasNoErrors();
        $this->patch(route('applicants.update', [$job, $kedua]), ['status' => 'accepted'])->assertSessionHasErrors('status');
        $this->assertSame(ApplicationStatus::Seen, $kedua->fresh()->status);

        $job->refresh()->update(['worker_count' => 2]);
        $this->patch(route('applicants.update', [$job, $kedua]), ['status' => 'accepted'])->assertSessionHasNoErrors();
        $this->assertSame(ApplicationStatus::Accepted, $kedua->fresh()->status);
    }

    public function test_form_edit_memberi_tahu_isian_yang_terkunci(): void
    {
        $job = $this->buatLowongan();
        $this->actingAs($job->user)->get(route('job-postings.edit', $job))->assertDontSee('tidak bisa diubah');

        $this->lamaran($job);
        $this->get(route('job-postings.edit', $job))->assertSee('Kategori, upah, dan satuan upah tidak bisa diubah');
        $this->put(route('job-postings.update', $job), $this->isian($job, ['title' => 'Judul Baru']))->assertSessionHasNoErrors();
        $this->assertSame('Judul Baru', $job->fresh()->title);
    }

    public function test_daftar_pelamar_menyebut_jumlah_diterima_jadwal_dan_status(): void
    {
        $job = $this->buatLowongan(['worker_count' => 2, 'status' => 'closed']);
        $this->lamaran($job, ApplicationStatus::Accepted);
        $this->lamaran($job);

        $this->actingAs($job->user)->get(route('applicants.index', $job))
            ->assertSeeText('2 pelamar, 1 dari 2 orang diterima')
            ->assertSee($job->workDateLabel().', '.$job->workTimeLabel())
            ->assertSee('Ditutup');
    }

    public function test_nasihat_untuk_pelamar_tidak_tampil_bagi_pemberi_kerja(): void
    {
        $job = $this->buatLowongan();
        $lamaran = $this->lamaran($job, ApplicationStatus::Accepted);

        $this->actingAs($job->user)->get(route('applications.contact.employer', [$job, $lamaran]))->assertOk()->assertDontSee('Sebelum menghubungi');
        $this->actingAs($lamaran->seekerProfile->user)->get(route('applications.contact.seeker', $lamaran))->assertOk()->assertSee('Sebelum menghubungi');
    }

    public function test_alasan_lowongan_disembunyikan_tampil_di_lowongan_saya(): void
    {
        $job = $this->buatLowongan();
        $admin = Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
        foreach ([['restored', 'Alasan lama'], ['hidden', 'Upah tidak masuk akal']] as [$tindakan, $alasan]) {
            $job->moderations()->create(['admin_id' => $admin->id, 'action' => $tindakan, 'reason' => $alasan]);
        }

        $this->actingAs($job->user)->get(route('job-postings.index'))->assertDontSee('Upah tidak masuk akal');

        $job->update(['is_hidden' => true]);
        $this->get(route('job-postings.index'))->assertSee('Alasan Admin: Upah tidak masuk akal')->assertDontSee('Alasan lama');
    }

    public function test_tombol_membuat_lowongan_sesuai_dengan_yang_terjadi(): void
    {
        $job = $this->buatLowongan();

        $this->actingAs($job->user)->get(route('job-postings.create'))->assertSee('Lihat pratinjau')->assertDontSee('Simpan Lowongan');
        $this->post(route('job-postings.preview'), $this->isian($job))->assertSee('Pasang lowongan')->assertDontSee('Simpan Lowongan');
    }

    private function diterimaDenganNomor(JobPosting $job, string $nomor): Application
    {
        $lamaran = $this->lamaran($job, ApplicationStatus::Accepted);
        $lamaran->seekerProfile->user->forceFill(['whatsapp_number' => $nomor])->save();

        return $lamaran;
    }

    public static function perubahanJadwal(): array
    {
        return [
            'tanggal' => [['work_date' => '2099-01-02'], '2 Jan 2099'],
            'jam' => [['start_time' => '09:30'], '09.30-16.00'],
            'alamat' => [['location_detail' => 'Jalan Baru No. 9'], 'Jalan Baru No. 9'],
        ];
    }

    #[DataProvider('perubahanJadwal')]
    public function test_pemberi_kerja_diingatkan_mengabari_pekerja_yang_diterima(array $ubah, string $isiPesan): void
    {
        $job = $this->buatLowongan(['worker_count' => 2]);
        $diterima = $this->diterimaDenganNomor($job, '6281200000001');
        $menunggu = $this->lamaran($job);
        $menunggu->seekerProfile->user->forceFill(['whatsapp_number' => '6281200000002'])->save();

        $halaman = $this->actingAs($job->user)->followingRedirects()->put(route('job-postings.update', $job), $this->isian($job, $ubah))
            ->assertSee('Kabari pekerja yang sudah diterima')
            ->assertSee('https://wa.me/6281200000001?text=', false)
            ->assertSee(rawurlencode($isiPesan), false)
            ->assertDontSee('6281200000002');
        $this->assertStringContainsString('no-store', $halaman->headers->get('Cache-Control'));

        // Nomor yang tampil dicatat seperti saat membuka halaman kontak.
        $this->assertDatabaseCount('contact_access_logs', 1);
        $this->assertDatabaseHas('contact_access_logs', ['application_id' => $diterima->id, 'user_id' => $job->user_id]);

        $this->get(route('job-postings.index'))->assertDontSee('Kabari pekerja yang sudah diterima');
    }

    public function test_tidak_ada_pengingat_kalau_jadwal_dan_alamat_tetap(): void
    {
        $job = $this->buatLowongan(['location_detail' => "Jalan A\nDekat pasar", 'start_time' => '08:00:00', 'end_time' => '16:00:00']);
        $this->diterimaDenganNomor($job, '6281200000001');

        // Browser mengirim baris baru sebagai \r\n.
        $this->actingAs($job->user)->followingRedirects()
            ->put(route('job-postings.update', $job), $this->isian($job, ['title' => 'Judul Baru', 'location_detail' => "Jalan A\r\nDekat pasar"]))
            ->assertSee('Lowongan berhasil diperbarui.')
            ->assertDontSee('Kabari pekerja');
        $this->assertDatabaseCount('contact_access_logs', 0);
    }

    public function test_nomor_pekerja_tidak_tampil_kalau_akses_kontak_dibatasi_admin(): void
    {
        $job = $this->buatLowongan();
        $this->diterimaDenganNomor($job, '6281200000001');
        $job->user->forceFill(['contact_restricted_at' => now()])->save();

        $this->actingAs($job->user)->followingRedirects()
            ->put(route('job-postings.update', $job), $this->isian($job, ['location_detail' => 'Jalan Baru No. 9']))
            ->assertDontSee('6281200000001');
        $this->assertDatabaseCount('contact_access_logs', 0);
    }

    public function test_alamat_beberapa_baris_tetap_utuh_di_form_edit(): void
    {
        $job = $this->buatLowongan(['location_detail' => "Jalan A\nDekat pasar"]);

        $this->actingAs($job->user)->get(route('job-postings.edit', $job))->assertSee("Jalan A\nDekat pasar</textarea>", false);
    }

    public function test_jumlah_pekerja_tidak_bisa_di_bawah_yang_sudah_diterima(): void
    {
        $job = $this->buatLowongan(['worker_count' => 3]);
        $this->lamaran($job, ApplicationStatus::Accepted);
        $this->lamaran($job, ApplicationStatus::Accepted);
        $this->actingAs($job->user);

        $this->put(route('job-postings.update', $job), $this->isian($job, ['worker_count' => 1]))
            ->assertSessionHasErrors(['worker_count' => 'Jumlah pekerja tidak bisa kurang dari 2 orang yang sudah diterima.']);
        $this->put(route('job-postings.update', $job), $this->isian($job, ['worker_count' => 2]));
        $this->assertSame(2, $job->fresh()->worker_count);
    }

    public function test_kerja_malam_boleh_dan_ditulis_selesai_besoknya(): void
    {
        $contoh = $this->buatLowongan();
        $this->actingAs($contoh->user)
            ->post(route('job-postings.store'), $this->isian($contoh, ['title' => 'Jaga Malam', 'start_time' => '20:00', 'end_time' => '05:00']))
            ->assertSessionHasNoErrors();

        $malam = JobPosting::firstWhere('title', 'Jaga Malam');
        $this->assertSame('20.00-05.00 (besoknya)', $malam->workTimeLabel());
        $this->assertSame('08.00-16.00', $contoh->workTimeLabel());
        $this->get(route('job-postings.public.show', $malam))->assertSee('20.00-05.00 (besoknya)');
    }

    public function test_pemilik_tidak_bisa_melaporkan_lowongannya_sendiri(): void
    {
        $job = $this->buatLowongan();
        $url = route('job-postings.public.show', $job);

        $this->actingAs($job->user)->get($url)
            ->assertSee('Ini lowongan Anda')
            ->assertDontSee('Kirim laporan')
            ->assertDontSee('Hanya akun Pencari Kerja');
        $this->from($url)->post(route('reports.store'), ['job_id' => $job->id, 'reason' => 'fraud'])
            ->assertRedirect($url)
            ->assertSessionHasErrors(['laporan' => 'Anda tidak bisa melaporkan lowongan sendiri.']);
        $this->assertDatabaseCount('reports', 0);

        $this->actingAs(User::factory()->employer()->identityVerified()->create())->get($url)
            ->assertSee('Kirim laporan')
            ->assertDontSee('Ini lowongan Anda');
    }

    public function test_beranda_pemberi_hanya_berisi_lowongannya_dengan_status(): void
    {
        $job = $this->buatLowongan(['title' => 'Lowongan Saya Ditutup', 'status' => 'closed']);
        $this->buatLowongan(['title' => 'Milik Orang Lain']);

        $this->actingAs($job->user)->get('/')
            ->assertSeeInOrder(['Lowongan Saya Ditutup', 'Ditutup', 'Lihat pelamar'])
            ->assertDontSee('Milik Orang Lain')
            ->assertDontSee('Lowongan terbaru')
            ->assertDontSee('Kategori pekerjaan');
    }

    public function test_judul_di_lowongan_saya_menuju_halaman_publik_selama_masih_tampil(): void
    {
        $job = $this->buatLowongan();
        $tautan = 'href="'.route('job-postings.public.show', $job).'"';

        $this->actingAs($job->user)->get(route('job-postings.index'))->assertSee($tautan, false);

        $job->update(['status' => 'closed']);
        $this->get(route('job-postings.index'))->assertDontSee($tautan, false);
    }

    public function test_formulir_menandai_pilihan_wajib_dan_menulis_upah_tanpa_desimal_kosong(): void
    {
        $job = $this->buatLowongan(['wage' => 120000]);

        $isi = $this->actingAs($job->user)->get(route('job-postings.edit', $job))->assertOk()->getContent();
        $this->assertStringContainsString('value="120000"', $isi);

        foreach (['category_id', 'province', 'job_type', 'wage_unit', 'payment_method', 'payment_time'] as $id) {
            $this->assertMatchesRegularExpression('~<label for="'.$id.'"[^>]*>[^<]*<span aria-hidden="true"~', $isi, $id);
        }
    }
}
