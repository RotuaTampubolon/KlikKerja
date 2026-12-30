<?php

namespace Tests\Feature;

use App\Enums\NotificationType;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
{
    parent::setUp();
    $this->withoutVite();
}
    private function makeUser(): User
{
    // Pencari Kerja yang sudah memilih peran, belum terverifikasi identitas.
    return User::factory()->seeker()->create();
}

    private function notify(User $user, string $message = 'Pesan uji'): Notification
    {
        NotificationService::send($user, NotificationType::Warning, $message, 'user', $user->id);

        return Notification::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    public function test_user_only_sees_own_notifications(): void
    {
        $me = $this->makeUser();
        $other = $this->makeUser();
        $this->notify($me, 'Milik saya');
        $this->notify($other, 'Milik orang lain');

        $this->actingAs($me)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Milik saya')
            ->assertDontSee('Milik orang lain');
    }

    public function test_membuka_halaman_menandai_semua_notifikasi_sendiri_sudah_dibaca(): void
    {
        $me = $this->makeUser();
        $mine = $this->notify($me);
        $theirs = $this->notify($this->makeUser());

        $this->actingAs($me)->getJson(route('notifications.count'))->assertOk()->assertJson(['unread' => 1]);

        // Kunjungan pertama masih menandai mana yang baru, kunjungan berikutnya tidak.
        $this->get(route('notifications.index'))
            ->assertSee('>Baru<', false)
            ->assertDontSee('Tandai')
            ->assertDontSee('belum dibaca');
        $this->getJson(route('notifications.count'))->assertJson(['unread' => 0]);
        $this->get(route('notifications.index'))->assertDontSee('>Baru<', false);

        $this->assertNotNull($mine->fresh()->read_at);
        $this->assertNull($theirs->fresh()->read_at);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
    }

    public function test_unverified_user_can_still_open_notifications(): void
    {
        // Pengguna baru (belum verifikasi identitas) tetap harus bisa membaca hasil verifikasinya.
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('notifications.index'))->assertOk();
    }
}