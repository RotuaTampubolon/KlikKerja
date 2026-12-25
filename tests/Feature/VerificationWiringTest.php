<?php

namespace Tests\Feature;

use App\Services\Verification\AdminVerificationService;
use App\Services\Verification\VerificationNotifier;
use App\Services\Verification\WebVerificationNotifier;
use Tests\TestCase;

// Test "pengkabelan": memastikan container Laravel bisa merakit service keputusan Admin TANPA bantuan test.
// Test lain memasang pemberi tahu palsu secara manual, sehingga pendaftaran yang lupa dibuat di
// VerificationServiceProvider tidak ketahuan oleh mereka, tetapi akan membuat halaman Admin error 500.
class VerificationWiringTest extends TestCase
{
    public function test_pemberi_tahu_terdaftar_di_container_dan_mengirim_notifikasi_web(): void
    {
        $this->assertInstanceOf(WebVerificationNotifier::class, app(VerificationNotifier::class));
    }

    public function test_service_keputusan_admin_bisa_dibuat_container(): void
    {
        $this->assertInstanceOf(AdminVerificationService::class, app(AdminVerificationService::class));
    }
}