<?php

namespace Tests\Feature;

use App\Enums\NotificationType;
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SanctionIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): Admin
    {
        return Admin::create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => 'rahasia123',
        ]);
    }

    public function test_peringatan_tercatat_di_audit_dan_memberi_notifikasi(): void
    {
        $admin = $this->admin();
        $user = User::factory()->seeker()->create();

        $this->actingAs($admin, 'admin')
            ->post("/admin/pengguna/{$user->id}/peringatan", ['reason' => 'Iklan menyesatkan'])
            ->assertRedirect();

        $log = AuditLog::where('action', 'user.warned')->first();
        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame($user->id, $log->subject_id);

        $notif = Notification::where('user_id', $user->id)->first();
        $this->assertNotNull($notif);
        $this->assertSame(NotificationType::Warning, $notif->type);
        $this->assertStringContainsString('Iklan menyesatkan', $notif->message);
    }

    public function test_suspend_tercatat_dan_notifikasi_memuat_batas_waktu(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($this->admin(), 'admin')
            ->post("/admin/pengguna/{$user->id}/suspend", ['reason' => 'Spam', 'days' => 7])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'user.suspended', 'subject_id' => $user->id]);

        $notif = Notification::where('user_id', $user->id)->first();
        $this->assertSame(NotificationType::Sanction, $notif->type);
        $this->assertStringContainsString('ditangguhkan sampai', $notif->message);
    }

    public function test_blokir_tercatat_dan_memberi_notifikasi(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($this->admin(), 'admin')
            ->post("/admin/pengguna/{$user->id}/blokir", ['reason' => 'Penipuan'])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'user.banned', 'subject_id' => $user->id]);
        $this->assertDatabaseHas('notifications', ['user_id' => $user->id, 'type' => 'sanction']);
    }

    public function test_pemulihan_tercatat_dan_memberi_notifikasi(): void
    {
        $admin = $this->admin();
        $user = User::factory()->seeker()->create();

        $this->actingAs($admin, 'admin')
            ->post("/admin/pengguna/{$user->id}/blokir", ['reason' => 'Penipuan']);
        $this->post("/admin/pengguna/{$user->id}/pulihkan", ['reason' => 'Banding diterima'])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'user.restored', 'subject_id' => $user->id]);
        $this->assertSame(2, Notification::where('user_id', $user->id)->count());
    }

    public function test_aksi_yang_ditolak_tidak_membuat_audit_atau_notifikasi(): void
    {
        $user = User::factory()->seeker()->create();

        // Akun tidak sedang dibatasi, jadi pemulihan ditolak.
        $this->actingAs($this->admin(), 'admin')
            ->post("/admin/pengguna/{$user->id}/pulihkan", ['reason' => 'Coba'])
            ->assertSessionHasErrors('sanction');

        $this->assertDatabaseCount('audit_logs', 0);
        $this->assertDatabaseCount('notifications', 0);
    }
}