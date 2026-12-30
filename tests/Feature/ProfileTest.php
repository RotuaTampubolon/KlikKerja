<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;
use App\Enums\AccountType;

class ProfileTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // View memakai @vite, yang butuh hasil build asset. Di test kita matikan
        // supaya test tidak bergantung pada `npm run build` (juga di komputer teman).
        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/profil')->assertRedirectToRoute('login');
    }

    public function test_profil_dibuat_otomatis_saat_dibuka(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->get('/profil')->assertOk();

        $this->assertDatabaseHas('seeker_profiles', ['user_id' => $user->id]);
    }

    public function test_ringkasan_tersimpan(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)
            ->put('/profil', ['summary' => 'Berpengalaman di warung'])
            ->assertRedirectToRoute('profile.show');

        $this->assertDatabaseHas('seeker_profiles', [
            'user_id' => $user->id,
            'summary' => 'Berpengalaman di warung',
        ]);
    }

    public function test_ringkasan_lebih_dari_300_karakter_ditolak(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)
            ->put('/profil', ['summary' => str_repeat('a', 301)])
            ->assertSessionHasErrors('summary');
    }

    public function test_badge_menampilkan_status_verifikasi(): void
    {
        $belum = User::factory()->seeker()->create();
        $sudah = User::factory()->seeker()->identityVerified()->create();

        $this->actingAs($belum)->get('/profil')->assertSee('Belum terverifikasi');
        $this->actingAs($sudah)->get('/profil')->assertSee('Terverifikasi');
    }

    public function test_pemberi_kerja_membuka_halaman_profil_usaha(): void
    {
        
        $user = User::factory()->employer()->create();

        $this->actingAs($user, 'web')
            ->get('/profil')
            ->assertOk()
            ->assertSee('Jenis akun');

        // Membuka halaman TIDAK membuat baris: profil baru lahir saat disimpan.
        $this->assertDatabaseMissing('employer_profiles', ['user_id' => $user->id]);
    }

    public function test_pemberi_kerja_menyimpan_profil(): void
    {
        $user = User::factory()->employer()->create();
        $type = AccountType::cases()[0];

        $this->actingAs($user, 'web')
            ->put('/profil', [
                'account_type' => $type->value,
                'display_name' => 'Warung Bu Sari',
                'additional_info' => 'Butuh kurir harian',
            ])
            ->assertRedirectToRoute('profile.show');

        $this->assertDatabaseHas('employer_profiles', [
            'user_id' => $user->id,
            'account_type' => $type->value,
            'display_name' => 'Warung Bu Sari',
        ]);
    }

    public function test_nama_wajib_diisi(): void
    {
        $user = User::factory()->employer()->create();

        $this->actingAs($user, 'web')
            ->put('/profil', ['account_type' => AccountType::cases()[0]->value, 'display_name' => ''])
            ->assertSessionHasErrors('display_name');
    }

    public function test_jenis_akun_tidak_valid_ditolak(): void
    {
        $user = User::factory()->employer()->create();

        $this->actingAs($user, 'web')
            ->put('/profil', ['account_type' => 'bukan-jenis', 'display_name' => 'Usaha'])
            ->assertSessionHasErrors('account_type');
    }

    public function test_pemberi_kerja_tidak_bisa_membuka_pengalaman_kerja(): void
    {
        $user = User::factory()->employer()->create();

        // Route pengalaman kerja tetap khusus Pencari Kerja (role:seeker).
        $this->actingAs($user, 'web')
            ->post('/profil/pengalaman', ['title' => 'x', 'workplace' => 'y', 'started_at' => '2024-01-01'])
            ->assertForbidden();
    }

    public function test_profil_pencari_menampilkan_data_akun_dan_jumlah_lamaran(): void
    {
        $user = User::factory()->seeker()->identityVerified()->create();
        $user->forceFill(['whatsapp_number' => '6281200001111'])->save();
        $profil = $user->seekerProfile()->create();

        foreach (['sent', 'rejected', 'accepted'] as $status) {
            Application::create(['job_id' => $this->buatLowongan()->id, 'seeker_profile_id' => $profil->id])
                ->forceFill(['status' => $status])->save();
        }

        // Lamaran orang lain tidak ikut dihitung.
        Application::create([
            'job_id' => $this->buatLowongan()->id,
            'seeker_profile_id' => User::factory()->seeker()->create()->seekerProfile()->create()->id,
        ]);

        $this->actingAs($user)->get('/profil')
            ->assertSee($user->email)
            ->assertSee('+6281200001111')
            ->assertSee('Bergabung sejak')
            ->assertSeeInOrder(['Lamaran dikirim', '3', 'Diterima', '1'])
            ->assertDontSee('Verifikasi identitas');
    }

    public function test_tombol_verifikasi_mengikuti_status(): void
    {
        $user = User::factory()->seeker()->create();
        $this->actingAs($user)->get('/profil')->assertSee('Verifikasi identitas');

        $user->forceFill(['verification_status' => 'rejected'])->save();
        $this->actingAs($user->fresh())->get('/profil')->assertSee('Ajukan verifikasi ulang');

        $user->forceFill(['verification_status' => 'pending'])->save();
        $this->actingAs($user->fresh())->get('/profil')
            ->assertDontSee('Verifikasi identitas')
            ->assertDontSee('Ajukan verifikasi ulang');
    }

    public function test_ringkasan_yang_sudah_diisi_tampil_sebagai_tulisan(): void
    {
        $user = User::factory()->seeker()->create();
        $this->actingAs($user)->get('/profil')->assertDontSee('data-ringkasan', false);

        $user->seekerProfile()->update(['summary' => 'Terbiasa kerja <b>kebun</b>']);
        $this->actingAs($user->fresh())->get('/profil')
            ->assertSee('data-ringkasan', false)
            ->assertSee('Terbiasa kerja <b>kebun</b>')
            ->assertDontSee('<b>kebun</b>', false);
    }

    public function test_profil_pemberi_menampilkan_jumlah_lowongan_dan_label_indonesia(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        $this->buatLowongan(['user_id' => $user->id]);
        $this->buatLowongan(['user_id' => $user->id])->forceFill(['status' => 'closed'])->save();
        $this->buatLowongan(['user_id' => $user->id, 'work_date' => now()->subDay()->toDateString()]); // sudah lewat
        $this->buatLowongan();

        $this->actingAs($user)->get('/profil')
            ->assertSee($user->email)
            ->assertViewHas('angka', ['Lowongan dibuat' => 3, 'Masih aktif' => 1])
            ->assertSee('Perorangan')
            ->assertSee('Usaha')
            ->assertDontSee('Individual')
            ->assertDontSee('Business');
    }
}
