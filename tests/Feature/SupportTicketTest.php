<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Notification;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class SupportTicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): Admin
    {
        $admin = Admin::create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => 'rahasia123',
        ]);
        $admin->forceFill(['two_factor_secret' => (new Google2FA)->generateSecretKey()])->save();

        return $admin;
    }

    private function tiket(User $user, string $subject = 'Tidak bisa melamar', ?string $status = null): SupportTicket
    {
        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => $subject,
            'message' => 'Tombol lamar tidak berfungsi.',
        ]);

        if ($status !== null) {
            $ticket->forceFill(['status' => $status])->save();
        }

        return $ticket->fresh();
    }

    // ---- Sisi pengguna ----

    public function test_tamu_bisa_membuka_halaman_bantuan(): void
    {
        $this->get('/bantuan')->assertOk();
    }

    public function test_pengguna_mengirim_tiket_berstatus_open(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->post('/bantuan/tiket', [
            'subject' => 'Akun saya bermasalah',
            'message' => 'Saya tidak bisa masuk.',
        ])->assertRedirectToRoute('help.index');

        $this->assertDatabaseHas('support_tickets', [
            'user_id' => $user->id,
            'subject' => 'Akun saya bermasalah',
            'status' => 'open',
        ]);
    }

    public function test_validasi_tiket_menolak_input_kosong(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->post('/bantuan/tiket', ['subject' => '', 'message' => ''])
            ->assertSessionHasErrors(['subject', 'message']);

        $this->assertDatabaseCount('support_tickets', 0);
    }

    public function test_pengguna_tidak_bisa_memaksa_status_atau_penugasan(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->post('/bantuan/tiket', [
            'subject' => 'Coba curang',
            'message' => 'Isi.',
            'status' => 'resolved',
            'assigned_to' => 1,
        ]);

        $this->assertDatabaseHas('support_tickets', [
            'subject' => 'Coba curang',
            'status' => 'open',
            'assigned_to' => null,
        ]);
    }

    public function test_tamu_tidak_bisa_mengirim_tiket(): void
    {
        $this->post('/bantuan/tiket', ['subject' => 'x', 'message' => 'y'])
            ->assertRedirectToRoute('login');

        $this->assertDatabaseCount('support_tickets', 0);
    }

    public function test_pengguna_tidak_bisa_melihat_tiket_orang_lain(): void
    {
        $pemilik = User::factory()->seeker()->create();
        $lain = User::factory()->seeker()->create();
        $ticket = $this->tiket($pemilik);

        $this->actingAs($lain)->get("/bantuan/tiket/{$ticket->id}")->assertForbidden();
    }

    public function test_pengguna_bisa_melihat_tiket_sendiri(): void
    {
        $user = User::factory()->seeker()->create();
        $ticket = $this->tiket($user, 'Judul tiket saya');

        $this->actingAs($user)->get("/bantuan/tiket/{$ticket->id}")
            ->assertOk()
            ->assertSee('Judul tiket saya');
    }

    public function test_halaman_bantuan_hanya_memuat_tiket_sendiri(): void
    {
        $user = User::factory()->seeker()->create();
        $lain = User::factory()->seeker()->create();
        $this->tiket($user, 'Tiket milik saya');
        $this->tiket($lain, 'Tiket milik orang lain');

        $this->actingAs($user)->get('/bantuan')
            ->assertOk()
            ->assertSee('Tiket milik saya')
            ->assertDontSee('Tiket milik orang lain');
    }

    public function test_tiket_baru_masuk_antrean_admin(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->post('/bantuan/tiket', [
            'subject' => 'Masuk antrean',
            'message' => 'Isi.',
        ]);

        $ticket = SupportTicket::where('subject', 'Masuk antrean')->firstOrFail();

        $this->assertDatabaseHas('admin_tasks', [
            'type' => 'ticket',
            'ref_type' => 'support_ticket',
            'ref_id' => $ticket->id,
            'status' => 'open',
        ]);
    }

    // ---- Sisi Admin ----

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin/tiket')->assertRedirectToRoute('admin.login');
    }

    public function test_pengguna_biasa_tidak_bisa_membuka_tiket_admin(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->get('/admin/tiket')->assertRedirectToRoute('admin.login');
    }

    public function test_admin_melihat_daftar_tiket(): void
    {
        $this->tiket(User::factory()->seeker()->create(), 'Tiket untuk admin');

        $this->actingAs($this->admin(), 'admin')->get('/admin/tiket')
            ->assertOk()
            ->assertSee('Tiket untuk admin');
    }

    public function test_admin_mengubah_status_dan_menugaskan_tiket(): void
    {
        $admin = $this->admin();
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($admin, 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'in_progress',
            'assigned_to' => $admin->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
            'assigned_to' => $admin->id,
        ]);
    }

    public function test_perubahan_tiket_dicatat_di_audit_log(): void
    {
        $admin = $this->admin();
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($admin, 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'resolved',
            'assigned_to' => $admin->id,
            'admin_reply' => 'Silakan muat ulang halaman.',
        ]);

        $this->assertDatabaseHas('audit_logs', ['action' => 'ticket.updated']);
    }

    public function test_admin_bisa_membatalkan_penugasan(): void
    {
        $admin = $this->admin();
        $ticket = $this->tiket(User::factory()->seeker()->create());
        $ticket->forceFill(['assigned_to' => $admin->id])->save();

        $this->actingAs($admin, 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'open',
            'assigned_to' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'assigned_to' => null]);
    }

    public function test_status_tidak_dikenal_ditolak(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($this->admin(), 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'selesai-banget',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'status' => 'open']);
    }

    public function test_penugasan_ke_admin_yang_tidak_ada_ditolak(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($this->admin(), 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'open',
            'assigned_to' => 9999,
        ])->assertSessionHasErrors('assigned_to');
    }

    public function test_filter_status_menyaring_daftar(): void
    {
        $user = User::factory()->seeker()->create();
        $this->tiket($user, 'Tiket terbuka');
        $this->tiket($user, 'Tiket selesai', 'resolved');

        $this->actingAs($this->admin(), 'admin')->get('/admin/tiket?status=resolved')
            ->assertOk()
            ->assertSee('Tiket selesai')
            ->assertDontSee('Tiket terbuka');
    }

    // ---- Balasan Admin ----

    public function test_admin_membalas_tiket_dan_pengirim_membaca_balasannya(): void
    {
        $user = User::factory()->seeker()->create();
        $ticket = $this->tiket($user);

        $this->actingAs($this->admin(), 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'resolved',
            'admin_reply' => 'Silakan muat ulang halaman, lalu coba lagi.',
        ])->assertSessionHasNoErrors();

        $kabar = Notification::sole();
        $this->assertSame($user->id, (int) $kabar->user_id);
        $this->assertSame('Tiket bantuan "Tidak bisa melamar" sudah dibalas Admin. Status: Selesai.', $kabar->message);

        $this->actingAs($user)->get($kabar->url())
            ->assertOk()
            ->assertSee('Balasan Admin')
            ->assertSee('Silakan muat ulang halaman, lalu coba lagi.')
            ->assertSee('kirim tiket baru');
    }

    public function test_tiket_tidak_bisa_diselesaikan_tanpa_balasan(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($this->admin(), 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'resolved',
            'admin_reply' => '   ',
        ])->assertSessionHasErrors(['admin_reply' => 'Balasan wajib diisi sebelum tiket ditandai Selesai.']);

        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'status' => 'open']);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_balasan_yang_diperbaiki_dikabarkan_lagi_tetapi_simpan_ulang_tidak(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());
        $this->actingAs($this->admin(), 'admin');
        $kirim = fn (string $balasan) => $this->patch("/admin/tiket/{$ticket->id}", ['status' => 'in_progress', 'admin_reply' => $balasan]);

        $kirim('Sedang diperiksa.');
        $kirim('Sedang diperiksa.');
        $this->assertDatabaseCount('notifications', 1);

        $kirim('Sudah diperbaiki.');
        $this->assertDatabaseCount('notifications', 2);
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'admin_reply' => 'Sudah diperbaiki.']);
    }

    public function test_balasan_yang_sudah_dikirim_tidak_bisa_dikosongkan(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());
        $ticket->forceFill(['admin_reply' => 'Sudah dijawab.'])->save();

        $this->actingAs($this->admin(), 'admin')->patch("/admin/tiket/{$ticket->id}", [
            'status' => 'open',
            'admin_reply' => '',
        ])->assertSessionHasErrors('admin_reply');

        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'admin_reply' => 'Sudah dijawab.']);
    }

    public function test_tiket_belum_dibalas_tidak_menampilkan_kotak_balasan_dan_isinya_aman(): void
    {
        $user = User::factory()->seeker()->create();
        $ticket = $this->tiket($user);

        $this->actingAs($user)->get("/bantuan/tiket/{$ticket->id}")->assertDontSee('Balasan Admin');

        $ticket->forceFill(['admin_reply' => '<script>alert(1)</script>'])->save();
        $this->get("/bantuan/tiket/{$ticket->id}")
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_pengguna_tidak_bisa_mengisi_balasan_sendiri(): void
    {
        $this->actingAs(User::factory()->seeker()->create())->post('/bantuan/tiket', [
            'subject' => 'Coba curang',
            'message' => 'Isi.',
            'admin_reply' => 'Balasan palsu.',
        ]);

        $this->assertDatabaseMissing('support_tickets', ['admin_reply' => 'Balasan palsu.']);
        $this->assertDatabaseHas('support_tickets', ['subject' => 'Coba curang', 'admin_reply' => null]);
    }

    public function test_halaman_tiket_admin_punya_kotak_balasan_dan_tanpa_tombol_email(): void
    {
        $ticket = $this->tiket(User::factory()->seeker()->create());

        $this->actingAs($this->admin(), 'admin')->get("/admin/tiket/{$ticket->id}")
            ->assertSee('name="admin_reply"', false)
            ->assertDontSee('mailto:');
    }
}
