<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('barang-masuk.index'))->assertRedirect(route('login'));
        $this->get(route('laporan-mingguan.index'))->assertRedirect(route('login'));
        $this->get(route('notifikasi.index'))->assertRedirect(route('login'));
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_landing_page_is_public(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Surtec');
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('login', ['role' => 'admin']), false)
            ->assertSee(route('login', ['role' => 'user']), false)
            ->assertSee(__('auth.login_admin'))
            ->assertSee(__('auth.login_user'))
            ->assertDontSee('id="admin-email"', false)
            ->assertDontSee('id="user-email"', false)
            ->assertSee(route('landing'), false)
            ->assertSee(__('auth.back_to_home'))
            ->assertSee(__('auth.register'))
            ->assertDontSee('admin@surtec.co.id')
            ->assertDontSee('user@surtec.co.id');

        User::factory()->create(['role' => 'admin']);

        $this->get(route('login'))
            ->assertSee(__('auth.register'));

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('landing'), false)
            ->assertSee(__('auth.back_to_home'));
    }

    public function test_landing_page_offers_admin_login_and_user_registration(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee(route('login', ['role' => 'admin']), false)
            ->assertSee(route('register'), false)
            ->assertSee(__('role.admin'))
            ->assertSee(__('auth.register_user'))
            ->assertDontSee(route('register', ['role' => 'admin']), false);

        User::factory()->create(['role' => 'admin']);

        $this->get(route('landing'))
            ->assertSee(route('login', ['role' => 'admin']), false)
            ->assertSee(route('register'), false)
            ->assertDontSee(__('auth.register_admin_first'));
    }

    public function test_registration_page_only_offers_user_accounts(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertDontSee('name="role"', false)
            ->assertDontSee('value="admin"', false)
            ->assertSee(__('auth.register_subtitle'));

        User::factory()->create(['role' => 'admin']);

        $this->get(route('register'))
            ->assertDontSee('name="role"', false)
            ->assertDontSee('value="admin"', false);
    }

    public function test_admin_account_can_only_be_provisioned_from_the_console(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nama admin', 'Admin Khusus')
            ->expectsQuestion('Email admin', 'admin-khusus@surtec.co.id')
            ->expectsQuestion('Password admin (minimal 12 karakter)', 'AdminStrong123!')
            ->expectsQuestion('Konfirmasi password admin', 'AdminStrong123!')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin-khusus@surtec.co.id')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('AdminStrong123!', $admin->password));
    }

    public function test_role_specific_login_link_only_shows_the_selected_login_form(): void
    {
        $this->get(route('login', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('<form method="POST" action="'.route('login', ['role' => 'admin']).'"', false)
            ->assertSee('id="admin-email"', false)
            ->assertSee('name="role" value="admin"', false)
            ->assertDontSee('id="user-email"', false);

        $this->get(route('login', ['role' => 'user']))
            ->assertOk()
            ->assertSee('<form method="POST" action="'.route('login', ['role' => 'user']).'"', false)
            ->assertSee('id="user-email"', false)
            ->assertSee('name="role" value="user"', false)
            ->assertDontSee('id="admin-email"', false);
    }

    public function test_admin_can_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@surtec.co.id',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin@surtec.co.id',
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_can_login_with_user_role(): void
    {
        $user = User::factory()->create([
            'email' => 'user@surtec.co.id',
            'role' => 'user',
        ]);

        $this->post(route('login'), [
            'email' => 'user@surtec.co.id',
            'password' => 'password',
            'role' => 'user',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_a_role_that_does_not_match_the_account(): void
    {
        User::factory()->create([
            'email' => 'user@surtec.co.id',
            'role' => 'user',
        ]);

        $this->post(route('login'), [
            'email' => 'user@surtec.co.id',
            'password' => 'password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create(['email' => 'salah@surtec.co.id']);

        $this->post(route('login'), [
            'email' => 'salah@surtec.co.id',
            'password' => 'rahasia',
            'role' => 'user',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_public_registration_creates_user_even_when_admin_role_is_forged(): void
    {
        $this->post(route('register'), [
            'name' => 'Operator Gudang',
            'email' => 'operator@surtec.co.id',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department' => 'Gudang',
            'phone' => '021-5009999',
        ])->assertRedirect(route('login', ['role' => 'user']));

        $user = User::where('email', 'operator@surtec.co.id')->firstOrFail();

        $this->assertFalse($user->isAdmin());
        $this->assertSame('user', $user->role);
        $this->assertGuest();
    }

    public function test_public_registration_always_creates_user(): void
    {
        User::factory()->create(['role' => 'admin']);

        $this->post(route('register'), [
            'name' => 'Operator Baru',
            'email' => 'operator-baru@surtec.co.id',
            'role' => 'user',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login', ['role' => 'user']));

        $this->assertSame('user', User::where('email', 'operator-baru@surtec.co.id')->value('role'));
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_locale_switch_persists_to_user(): void
    {
        $user = User::factory()->create(['language' => 'id']);

        $this->actingAs($user)
            ->get(route('locale.update', 'en'))
            ->assertRedirect();

        $this->assertSame('en', $user->fresh()->language);
        $this->assertSame('en', session('locale'));
    }

    public function test_locale_route_only_accepts_supported_language(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/locale/jp')
            ->assertNotFound();
    }
}
