<?php

namespace Tests\Feature;

use App\Enums\NotificationType;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_menyimpan_notifikasi_untuk_penerima(): void
    {
        $user = User::factory()->create();

        $notification = NotificationService::send(
            $user,
            NotificationType::NewApplication,
            'Ada lamaran baru.',
            'application',
            7,
        );

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'user_id' => $user->id,
            'type' => 'new_application',
            'message' => 'Ada lamaran baru.',
            'ref_type' => 'application',
            'ref_id' => 7,
            // Notifikasi baru harus belum dibaca.
            'read_at' => null,
        ]);
    }

    public function test_type_dibaca_kembali_sebagai_enum(): void
    {
        $user = User::factory()->create();

        $notification = NotificationService::send(
            $user,
            NotificationType::ApplicationAccepted,
            'Lamaran Anda diterima.',
            'application',
            1,
        );

        $this->assertSame(
            NotificationType::ApplicationAccepted,
            $notification->fresh()->type,
        );
    }

    public function test_notifikasi_hanya_masuk_ke_penerimanya(): void
    {
        $penerima = User::factory()->create();
        $lain = User::factory()->create();

        NotificationService::send(
            $penerima,
            NotificationType::NewApplication,
            'Ada lamaran baru.',
            'application',
            1,
        );

        $this->assertSame(1, $penerima->notifications()->count());
        $this->assertSame(0, $lain->notifications()->count());
    }

    public function test_type_berupa_string_ditolak(): void
    {
        $user = User::factory()->create();

        // Kesalahan ketik di modul lain harus ketahuan segera, bukan
        // tersimpan diam-diam.
        $this->expectException(\TypeError::class);

        NotificationService::send($user, 'new_application', 'x', 'application', 1);
    }
}