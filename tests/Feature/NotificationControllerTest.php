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

    public function test_unread_count_goes_down_after_reading(): void
    {
        $user = $this->makeUser();
        $first = $this->notify($user);
        $this->notify($user);

        $this->actingAs($user)->getJson(route('notifications.count'))
            ->assertOk()->assertJson(['unread' => 2]);

        $this->actingAs($user)->post(route('notifications.read', $first));

        $this->actingAs($user)->getJson(route('notifications.count'))
            ->assertJson(['unread' => 1]);
    }

    public function test_mark_as_read_sets_read_at(): void
    {
        $user = $this->makeUser();
        $notification = $this->notify($user);

        $this->actingAs($user)->post(route('notifications.read', $notification))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_cannot_mark_someone_elses_notification(): void
    {
        $owner = $this->makeUser();
        $intruder = $this->makeUser();
        $notification = $this->notify($owner);

        $this->actingAs($intruder)->post(route('notifications.read', $notification))
            ->assertForbidden();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_read_all_only_affects_own_notifications(): void
    {
        $me = $this->makeUser();
        $other = $this->makeUser();
        $mine = $this->notify($me);
        $theirs = $this->notify($other);

        $this->actingAs($me)->post(route('notifications.read-all'))->assertRedirect();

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