<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_can_view_profile_page(): void
    {
        $user = User::factory()->employer()->create();

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk();
        $response->assertViewIs('profil.pemberi');
    }

    public function test_guest_is_redirected_to_login_when_accessing_profile(): void
    {
        $response = $this->get(route('profile.show'));

        $response->assertRedirect(route('login'));
    }

    public function test_employer_can_save_profile(): void
    {
        $user = User::factory()->employer()->create();

        $region = Region::create([
            'name' => 'Medan',
            'slug' => 'medan-test-profile',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'account_type' => 'business',
            'display_name' => 'Toko Doy',
            'region_id' => $region->id,
            'additional_info' => 'Usaha perdagangan kebutuhan sehari-hari.',
        ]);

        $response->assertRedirect(route('profile.show'));
        $response->assertSessionHas('status', 'Profil disimpan.');

        $this->assertDatabaseHas('employer_profiles', [
            'user_id' => $user->id,
            'account_type' => 'business',
            'display_name' => 'Toko Doy',
            'region_id' => $region->id,
            'additional_info' => 'Usaha perdagangan kebutuhan sehari-hari.',
        ]);
    }

    public function test_employer_can_update_existing_profile(): void
    {
        $user = User::factory()->employer()->create();

        $region = Region::create([
            'name' => 'Medan',
            'slug' => 'medan-update-profile',
        ]);

        // Simpan profil pertama.
        $this->actingAs($user)->put(route('profile.update'), [
            'account_type' => 'individual',
            'display_name' => 'Doy Denggan',
            'region_id' => $region->id,
            'additional_info' => 'Profil awal.',
        ]);

        // Perbarui profil yang sama.
        $response = $this->put(route('profile.update'), [
            'account_type' => 'business',
            'display_name' => 'Toko Doy Updated',
            'region_id' => $region->id,
            'additional_info' => 'Profil sudah diperbarui.',
        ]);

        $response->assertRedirect(route('profile.show'));
        $response->assertSessionHas('status', 'Profil disimpan.');

        $this->assertDatabaseHas('employer_profiles', [
            'user_id' => $user->id,
            'account_type' => 'business',
            'display_name' => 'Toko Doy Updated',
            'region_id' => $region->id,
            'additional_info' => 'Profil sudah diperbarui.',
        ]);

        // Satu user tetap hanya memiliki satu profil.
        $this->assertDatabaseCount('employer_profiles', 1);
    }

    public function test_seeker_sees_seeker_profile_instead_of_employer_profile(): void
    {
        $user = User::factory()->seeker()->create();

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk();
        $response->assertViewIs('profil.pencari');
        $this->assertDatabaseMissing('employer_profiles', [
            'user_id' => $user->id,
        ]);
    }
}