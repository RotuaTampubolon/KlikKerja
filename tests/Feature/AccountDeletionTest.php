<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminTask;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AdminTaskQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    use MembuatLowongan;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => 'rahasia123']);
    }

    private function mintaDihapus(User $user): User
    {
        $user->forceFill(['deletion_requested_at' => now()->subDay()])->save();

        return $user;
    }

    public function test_admin_melihat_permintaan_di_dashboard_menu_dan_saringan(): void
    {
        $peminta = $this->mintaDihapus(User::factory()->seeker()->create(['name' => 'Budi Peminta']));
        User::factory()->seeker()->create(['name' => 'Sari Biasa']);
        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('1 pekerjaan perlu ditangani')
            ->assertSee('Permintaan hapus akun')
            ->assertSee(route('admin.users.show', $peminta))
            ->assertDontSee('Semua sudah ditangani');

        $this->get(route('admin.users.index', ['tampilan' => 'hapus']))->assertOk()
            ->assertSee('Budi Peminta')->assertDontSee('Sari Biasa');
        $this->get(route('admin.users.index'))->assertSee('Sari Biasa')->assertSee('Minta dihapus');
    }

    public function test_admin_menghapus_akun_yang_meminta(): void
    {
        $user = $this->mintaDihapus(User::factory()->employer()->create());
        $user->createToken('api');
        $job = $this->buatLowongan(['user_id' => $user->id]);
        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.users.show', $user))->assertSee('Hapus akun permanen')->assertSee('1 lowongan');
        $this->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index', ['tampilan' => 'hapus']))->assertSessionHas('status');

        $this->assertModelMissing($user);
        $this->assertModelMissing($job);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        // Jejaknya ada, tetapi tanpa nama dan email orang yang minta datanya dihapus.
        $log = AuditLog::where('action', 'user.deleted')->sole();
        $this->assertStringNotContainsString($user->email, json_encode($log->meta));
        $this->assertStringNotContainsString($user->name, json_encode($log->meta));
    }

    public function test_akun_yang_tidak_meminta_tidak_bisa_dihapus(): void
    {
        $user = User::factory()->seeker()->create();
        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.users.show', $user))->assertDontSee('Hapus akun permanen');
        $this->delete(route('admin.users.destroy', $user))->assertSessionHasErrors();

        $this->assertModelExists($user);
    }

    public function test_hanya_admin_yang_bisa_menghapus(): void
    {
        $user = $this->mintaDihapus(User::factory()->seeker()->create());

        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.login'));
        $this->actingAs($user, 'web')->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.login'));

        $this->assertModelExists($user);
    }

    public function test_tugas_admin_milik_akun_ikut_hilang(): void
    {
        $job = $this->buatLowongan();
        [$user, $lain] = User::factory()->seeker()->count(2)->create();
        foreach ([$user, $lain] as $pengirim) {
            $this->actingAs($pengirim, 'web');
            $this->post(route('reports.store'), ['job_id' => $job->id, 'reason' => 'fraud']);
            $this->post(route('support-tickets.store'), ['subject' => 'Bantuan', 'message' => 'Tolong bantu saya.']);
        }
        $this->assertSame(4, array_sum(AdminTaskQueue::openCounts()));

        $user->delete();

        $this->assertSame(2, array_sum(AdminTaskQueue::openCounts()));
        $this->assertSame(2, AdminTask::count());
    }

    public function test_pengguna_bisa_membatalkan_pengajuan(): void
    {
        $user = $this->mintaDihapus(User::factory()->seeker()->create());
        $this->actingAs($user, 'web');

        $this->get(route('settings.show'))->assertSee('Batalkan pengajuan');
        $this->delete(route('settings.delete.cancel'))
            ->assertRedirect(route('settings.show'))->assertSessionHas('status');

        $this->assertNull($user->fresh()->deletion_requested_at);
        $this->assertSame([], AdminTaskQueue::openCounts());
    }
}
