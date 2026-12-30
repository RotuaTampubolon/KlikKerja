<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Content;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class PersiapanHostingTest extends TestCase
{
    use RefreshDatabase;

    private function diHosting(?string $email = 'pengelola@contoh.test', ?string $sandi = 'sandi-admin-uji'): void
    {
        $this->app['env'] = 'production';
        config(['klikkerja.admin_email' => $email, 'klikkerja.admin_password' => $sandi]);
    }

    private function jalankan(string $seeder): void
    {
        $this->app->make($seeder)->setContainer($this->app)->__invoke();
    }

    public function test_di_hosting_admin_dibuat_dari_env_tanpa_kunci_bawaan(): void
    {
        $this->diHosting();
        $this->jalankan(AdminSeeder::class);

        $admin = Admin::sole();
        $this->assertSame('pengelola@contoh.test', $admin->email);
        $this->assertTrue(Hash::check('sandi-admin-uji', $admin->password));
        $this->assertNull($admin->two_factor_secret);
    }

    public function test_menjalankan_ulang_di_hosting_tidak_menghapus_kode_admin(): void
    {
        $this->diHosting();
        $this->jalankan(AdminSeeder::class);
        Admin::sole()->forceFill(['two_factor_secret' => 'KUNCIUJI'])->save();

        $this->jalankan(AdminSeeder::class);

        $this->assertSame('KUNCIUJI', Admin::sole()->two_factor_secret);
    }

    public function test_di_hosting_menolak_admin_tanpa_email_atau_kata_sandi_yang_cukup(): void
    {
        foreach ([[null, 'sandi-admin-uji'], ['pengelola@contoh.test', null], ['pengelola@contoh.test', 'pendek']] as [$email, $sandi]) {
            $this->diHosting($email, $sandi);

            try {
                $this->jalankan(AdminSeeder::class);
                $this->fail('Seharusnya menolak.');
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('ADMIN_', $e->getMessage());
            }
        }

        $this->assertSame(0, Admin::count());
    }

    public function test_data_awal_di_hosting_terisi_tanpa_akun_percobaan(): void
    {
        $this->diHosting();
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

        $this->assertSame(0, User::count());
        $this->assertSame(8, Category::count());
        $this->assertSame(8, Content::count());
        $this->assertSame(38, Region::where('type', 'province')->count());
    }

    public function test_di_laptop_akun_admin_demo_tetap_ada(): void
    {
        $this->jalankan(AdminSeeder::class);

        $admin = Admin::sole();
        $this->assertSame('admin@klikkerja.test', $admin->email);
        $this->assertNotNull($admin->two_factor_secret);
    }

    public function test_https_dari_server_perantara_hanya_dipercaya_kalau_diatur(): void
    {
        $this->assertSame('http://klik.test', $this->alamatLewatPerantara());

        Env::getRepository()->set('TRUSTED_PROXIES', '*');
        try {
            $this->refreshApplication();
            // Nama host kiriman perantara tetap diabaikan, supaya tautan di email tidak bisa dibelokkan.
            $this->assertSame('https://klik.test', $this->alamatLewatPerantara());
        } finally {
            Env::getRepository()->clear('TRUSTED_PROXIES');
            $this->refreshApplication();
        }
    }

    private function alamatLewatPerantara(): string
    {
        Route::get('/_uji-alamat', fn () => request()->root());

        return $this->get('http://klik.test/_uji-alamat', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'jahat.test'])->getContent();
    }
}
