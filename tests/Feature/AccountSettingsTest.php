<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/pengaturan')->assertRedirectToRoute('login');
    }

    public function test_pengguna_tanpa_peran_diarahkan_memilih_peran(): void
    {
        $user = User::factory()->create(); // role null

        $this->actingAs($user, 'web')->get('/pengaturan')->assertRedirect('/daftar/peran');
    }

    public function test_pencari_dan_pemberi_kerja_bisa_membuka_pengaturan(): void
    {
        foreach ([User::factory()->seeker()->create(), User::factory()->employer()->create()] as $user) {
            $this->actingAs($user, 'web')->get('/pengaturan')->assertOk()->assertSee('Pengaturan Akun');
        }
    }

    public function test_nama_bisa_diubah(): void
    {
        $user = User::factory()->seeker()->create(['name' => 'Lama']);

        $this->actingAs($user, 'web')
            ->put('/pengaturan', ['name' => 'Nama Baru'])
            ->assertRedirectToRoute('settings.show');

        $this->assertSame('Nama Baru', $user->fresh()->name);
    }

    public function test_nama_wajib_diisi(): void
    {
        $user = User::factory()->seeker()->create(['name' => 'Lama']);

        $this->actingAs($user, 'web')
            ->put('/pengaturan', ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertSame('Lama', $user->fresh()->name);
    }

    public function test_email_dan_peran_tidak_bisa_diubah_lewat_formulir(): void
    {
        $user = User::factory()->seeker()->create(['email' => 'asli@example.test']);

        $this->actingAs($user, 'web')->put('/pengaturan', [
            'name' => 'Nama Baru',
            'email' => 'peretas@example.test',
            'role' => 'employer',
        ]);

        $fresh = $user->fresh();
        $this->assertSame('asli@example.test', $fresh->email);
        $this->assertSame('seeker', $fresh->role->value);
    }

    public function test_hapus_akun_wajib_mengetik_konfirmasi(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user, 'web')
            ->post('/pengaturan/hapus-akun', ['confirmation' => 'hapus'])
            ->assertSessionHasErrors('confirmation');

        $this->assertNull($user->fresh()->deletion_requested_at);
    }

    public function test_hapus_akun_dicatat_dengan_waktu_pengajuan(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user, 'web')
            ->post('/pengaturan/hapus-akun', ['confirmation' => 'HAPUS'])
            ->assertRedirectToRoute('settings.show');

        $this->assertNotNull($user->fresh()->deletion_requested_at);
        // Hanya diajukan: akun dan datanya tidak langsung dihapus.
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_pengajuan_kedua_tidak_menimpa_waktu_pertama(): void
    {
        $user = User::factory()->seeker()->create();
        $user->forceFill(['deletion_requested_at' => now()->subDays(3)])->save();
        $pertama = $user->fresh()->deletion_requested_at;

        $this->actingAs($user, 'web')
            ->post('/pengaturan/hapus-akun', ['confirmation' => 'HAPUS'])
            ->assertSessionHasErrors('confirmation');

        $this->assertTrue($user->fresh()->deletion_requested_at->equalTo($pertama));
    }

    public function test_pengguna_diblokir_tidak_bisa_membuka_pengaturan(): void
    {
        $user = User::factory()->seeker()->create();
        $user->sanctions()->create(['type' => \App\Enums\SanctionType::Ban]);

        $this->actingAs($user, 'web')->get('/pengaturan')->assertRedirectToRoute('login');
    }
}