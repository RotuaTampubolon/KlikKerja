<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Content;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class ContentAdminTest extends TestCase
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

    private function konten(array $override = []): Content
    {
        return Content::create(array_merge([
            'type' => 'faq',
            'title' => 'Cara melamar',
            'body' => 'Buka lowongan lalu tekan Lamar.',
            'is_published' => true,
            'sort_order' => 0,
        ], $override));
    }

    public function test_tamu_diarahkan_ke_login_admin(): void
    {
        $this->get('/admin/konten')->assertRedirectToRoute('admin.login');
    }

    public function test_pengguna_biasa_tidak_bisa_membuka_konten_admin(): void
    {
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)->get('/admin/konten')->assertRedirectToRoute('admin.login');
    }

  public function test_admin_melihat_daftar_konten(): void
{
    $this->konten(['title' => 'Judul uji konten']);

    $this->actingAs($this->admin(), 'admin')->get('/admin/konten')
        ->assertOk()
        ->assertSee('Judul uji konten');
}
    public function test_admin_menambah_konten(): void
    {
        $this->actingAs($this->admin(), 'admin')->post('/admin/konten', [
            'type' => 'faq',
            'title' => 'Apa itu KlikKerja',
            'body' => 'Platform pekerjaan informal.',
            'is_published' => '1',
            'sort_order' => '3',
        ])->assertRedirectToRoute('admin.contents.index');

        $this->assertDatabaseHas('contents', [
            'title' => 'Apa itu KlikKerja',
            'is_published' => true,
            'sort_order' => 3,
        ]);
    }

    public function test_checkbox_tidak_dicentang_menjadi_draf(): void
    {
        $this->actingAs($this->admin(), 'admin')->post('/admin/konten', [
            'type' => 'banner',
            'title' => 'Banner draf',
            'body' => 'Isi banner.',
        ])->assertRedirectToRoute('admin.contents.index');

        $this->assertDatabaseHas('contents', [
            'title' => 'Banner draf',
            'is_published' => false,
        ]);
    }

    public function test_urutan_kosong_menjadi_nol(): void
    {
        $this->actingAs($this->admin(), 'admin')->post('/admin/konten', [
            'type' => 'faq',
            'title' => 'Tanpa urutan',
            'body' => 'Isi.',
            'sort_order' => '',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contents', ['title' => 'Tanpa urutan', 'sort_order' => 0]);
    }

    public function test_validasi_menolak_input_salah(): void
    {
        $this->actingAs($this->admin(), 'admin')->post('/admin/konten', [
            'type' => 'tidak-ada',
            'title' => '',
            'body' => '',
        ])->assertSessionHasErrors(['type', 'title', 'body']);

        $this->assertDatabaseCount('contents', 0);
    }

    public function test_admin_mengubah_konten(): void
    {
        $content = $this->konten();

        $this->actingAs($this->admin(), 'admin')->put(route('admin.contents.update', $content), [
            'type' => 'faq',
            'title' => 'Judul baru',
            'body' => 'Isi baru.',
            'is_published' => '1',
            'sort_order' => '1',
        ])->assertRedirectToRoute('admin.contents.index');

        $this->assertDatabaseHas('contents', ['id' => $content->id, 'title' => 'Judul baru']);
    }

    public function test_admin_menghapus_konten(): void
    {
        $content = $this->konten();

        $this->actingAs($this->admin(), 'admin')
            ->delete(route('admin.contents.destroy', $content))
            ->assertRedirectToRoute('admin.contents.index');

        $this->assertDatabaseMissing('contents', ['id' => $content->id]);
    }
}