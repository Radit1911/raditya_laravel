<?php

namespace Tests\Feature;

use App\Livewire\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_loads_current_identity(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'role' => 'admin',
            'department' => 'Gudang',
            'language' => 'en',
            'theme' => 'light',
        ]);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->assertSet('name', 'Budi Santoso')
            ->assertSet('department', 'Gudang')
            ->assertSet('language', 'en')
            ->assertSet('theme', 'light')
            ->assertSee('Administrator');
    }

    public function test_role_badge_falls_back_to_user_when_role_is_empty(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => ''])->saveQuietly();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->assertDontSee('role.');
    }

    public function test_user_can_update_identity(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('name', 'Nama Baru')
            ->set('email', 'baru@surtec.co.id')
            ->set('department', 'Quality Control')
            ->set('phone', '021-777888')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@surtec.co.id', $user->email);
        $this->assertSame('Quality Control', $user->department);
    }

    public function test_email_must_stay_unique(): void
    {
        User::factory()->create(['email' => 'terpakai@surtec.co.id']);
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('email', 'terpakai@surtec.co.id')
            ->call('saveProfile')
            ->assertHasErrors('email');
    }

    public function test_avatar_can_be_uploaded_and_removed(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('avatar', UploadedFile::fake()->image('foto.jpg'))
            ->call('saveProfile')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->call('deleteAvatar');

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_language_and_theme_are_persisted_and_broadcast(): void
    {
        $user = User::factory()->create(['language' => 'id', 'theme' => 'dark']);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('language', 'en')
            ->set('theme', 'light')
            ->call('savePreference')
            ->assertHasNoErrors()
            ->assertDispatched('prefs-updated');

        $user->refresh();

        $this->assertSame('en', $user->language);
        $this->assertSame('light', $user->theme);
        $this->assertSame('en', session('locale'));
    }

    public function test_invalid_preference_is_rejected(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('language', 'jp')
            ->call('savePreference')
            ->assertHasErrors('language');
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('currentPassword', 'salah-sekali')
            ->set('password', 'rahasia-baru-123')
            ->set('password_confirmation', 'rahasia-baru-123')
            ->call('changePassword')
            ->assertHasErrors('currentPassword');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('currentPassword', 'password')
            ->set('password', 'rahasia-baru-123')
            ->set('password_confirmation', 'rahasia-baru-123')
            ->call('changePassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('rahasia-baru-123', $user->fresh()->password));
    }

    public function test_password_confirmation_must_match(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('currentPassword', 'password')
            ->set('password', 'rahasia-baru-123')
            ->set('password_confirmation', 'beda-123')
            ->call('changePassword')
            ->assertHasErrors('password');
    }
}
