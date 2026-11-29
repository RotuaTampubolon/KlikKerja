<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleSelectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_tamu_tidak_bisa_memilih_peran(): void
    {
        $this->get('/daftar/peran')->assertRedirectToRoute('login');
        $this->post('/daftar/peran', ['role' => 'seeker', 'consent' => '1'])->assertRedirectToRoute('login');
    }

    public function test_halaman_pilih_peran_tampil_untuk_pengguna_tanpa_peran(): void
    {
        $user = User::factory()->create(); // role null

        $this->actingAs($user, 'web')->get('/daftar/peran')->assertOk();
    }

    public function test_peran_tersimpan_dan_dua_persetujuan_tercatat(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->post('/daftar/peran', ['role' => 'seeker', 'consent' => '1'])
            ->assertRedirect();

        $this->assertSame('seeker', $user->fresh()->role->value);

        // Dua persetujuan (syarat dan privasi), keduanya memakai versi dari config/legal.php.
        $this->assertDatabaseCount('user_consents', 2);
        $this->assertDatabaseHas('user_consents', ['user_id' => $user->id, 'version' => config('legal.terms_version')]);
        $this->assertDatabaseHas('user_consents', ['user_id' => $user->id, 'version' => config('legal.privacy_version')]);
    }

    public function test_tanpa_persetujuan_ditolak_dan_tidak_ada_yang_tersimpan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->post('/daftar/peran', ['role' => 'seeker'])
            ->assertSessionHasErrors();

        $this->assertNull($user->fresh()->role);
        $this->assertDatabaseCount('user_consents', 0); // transaksi: tidak ada separuh jadi
    }

    public function test_peran_palsu_ditolak(): void
    {
        $user = User::factory()->create();

        // 'admin' bukan nilai enum Role: Admin punya tabel dan guard sendiri.
        $this->actingAs($user, 'web')
            ->post('/daftar/peran', ['role' => 'admin', 'consent' => '1'])
            ->assertSessionHasErrors('role');

        $this->assertNull($user->fresh()->role);
    }

    public function test_peran_tidak_bisa_diganti_setelah_dipilih(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user, 'web')
            ->post('/daftar/peran', ['role' => 'employer', 'consent' => '1']);

        // Cek ulang di store(): peran dipilih sekali.
        $this->assertSame('seeker', $user->fresh()->role->value);
        $this->assertDatabaseCount('user_consents', 0);
    }
}