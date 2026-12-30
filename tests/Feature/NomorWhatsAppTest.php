<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Nomor WhatsApp yang diisi sebelum akun disetujui Admin (users.pending_whatsapp_number).
class NomorWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function isiNomor(?string $nomor)
    {
        return $this->post(route('verifikasi.nomor.store'), ['nomor' => $nomor]);
    }

    public function test_isi_nomor_langsung_ke_unggah_dokumen(): void
    {
        Storage::fake('private');
        $user = User::factory()->seeker()->create();
        $this->actingAs($user);

        $this->followingRedirects()->isiNomor('0812-3456-7890')
            ->assertSee('Unggah dokumen identitas')
            ->assertSee('+6281234567890');

        // Belum resmi: kolom whatsapp_number baru diisi setelah Admin menyetujui.
        $this->assertSame('6281234567890', $user->fresh()->pending_whatsapp_number);
        $this->assertNull($user->fresh()->whatsapp_number);

        $this->post(route('verifikasi.dokumen.store'), [
            'ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
            'selfie' => UploadedFile::fake()->create('selfie.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('6281234567890', Verification::sole()->phone_number);
    }

    public function test_nomor_yang_salah_ketik_bisa_diganti(): void
    {
        $this->actingAs(User::factory()->seeker()->create());
        $this->isiNomor('081234567890');

        $this->get(route('verifikasi.show'))->assertSee(route('verifikasi.show', ['ganti' => 1]));
        $this->get(route('verifikasi.show', ['ganti' => 1]))->assertSee('Lengkapi nomor WhatsApp');

        // Isian salah: formulir nomor dan pesannya tetap tampil, bukan halaman unggah.
        $this->followingRedirects()->isiNomor('021555')
            ->assertSee('Lengkapi nomor WhatsApp')
            ->assertSee('Nomor WhatsApp tidak valid');
        $this->followingRedirects()->isiNomor('081299998888')->assertSee('6281299998888')->assertDontSee('6281234567890');
    }

    public function test_nomor_tidak_valid_atau_kosong_ditolak(): void
    {
        $user = User::factory()->seeker()->create();
        $this->actingAs($user);

        $this->isiNomor('021555123')->assertSessionHasErrors('nomor');
        $this->isiNomor(null)->assertSessionHasErrors('nomor');

        $this->assertNull($user->fresh()->pending_whatsapp_number);
    }

    public function test_nomor_milik_akun_lain_ditolak_dengan_pesan_umum(): void
    {
        User::factory()->seeker()->create()->forceFill(['whatsapp_number' => '6281234567890'])->save();
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->followingRedirects()->isiNomor('081234567890')
            ->assertSee('Lengkapi nomor WhatsApp')
            ->assertSee('Nomor ini tidak dapat digunakan. Gunakan nomor WhatsApp lain.');

        $this->assertNull($user->fresh()->pending_whatsapp_number);
    }

    public function test_pemilik_resmi_boleh_memakai_nomornya_sendiri_lagi(): void
    {
        $user = User::factory()->seeker()->create();
        $user->forceFill(['whatsapp_number' => '6281234567890'])->save();

        $this->actingAs($user)->isiNomor('081234567890')->assertSessionHasNoErrors();
    }

    public function test_migration_memindahkan_nomor_terakhir_dari_tabel_otp(): void
    {
        $migration = require database_path('migrations/2026_12_30_100000_replace_otp_requests_with_pending_number.php');
        $selesai = User::factory()->seeker()->create();
        $belum = User::factory()->seeker()->create();

        $migration->down();
        foreach ([[$selesai, '6281200000001', now()], [$selesai, '6281200000002', now()], [$belum, '6281200000003', null]] as [$user, $nomor, $waktu]) {
            DB::table('otp_requests')->insert([
                'user_id' => $user->id, 'phone_number' => $nomor, 'code_hash' => 'x', 'expires_at' => now(), 'verified_at' => $waktu,
            ]);
        }
        $migration->up();

        $this->assertFalse(Schema::hasTable('otp_requests'));
        $this->assertSame('6281200000002', $selesai->fresh()->pending_whatsapp_number);
        $this->assertNull($belum->fresh()->pending_whatsapp_number);
    }
}
