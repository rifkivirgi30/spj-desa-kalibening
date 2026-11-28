<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_login_uses_username(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('Sistem Pengelolaan Dokumen')
            ->assertSee('Surat Pertanggungjawaban Kegiatan')
            ->assertSee('Desa Kalibening')
            ->assertSee('Pemerintah Desa Kalibening')
            ->assertSee('name="username"', false);
        $user = User::factory()->create(['username' => 'operator', 'password' => Hash::make('password')]);
        $this->post('/login', ['username' => 'operator', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected_with_generic_username_error(): void
    {
        User::factory()->create(['username' => 'operator', 'password' => Hash::make('password')]);
        $this->from('/login')->post('/login', ['username' => 'operator', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_authentication_error_is_indistinguishable_for_unknown_user_and_bad_password(): void
    {
        User::factory()->create(['username' => 'knownuser', 'password' => Hash::make('password')]);
        $first = $this->from('/login')->post('/login', ['username' => 'knownuser', 'password' => 'wrong']);
        $first->assertSessionHasErrors(['username' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.']);
        $second = $this->from('/login')->post('/login', ['username' => 'unknownuser', 'password' => 'wrong']);
        $second->assertSessionHasErrors(['username' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.']);
    }

    public function test_successful_login_regenerates_session_and_passwords_are_hashed(): void
    {
        $user = User::factory()->create(['username' => 'sessionuser', 'password' => Hash::make('password')]);
        $this->get('/login');
        $oldSessionId = session()->getId();
        $this->post('/login', ['username' => $user->username, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_login_form_includes_csrf_token(): void
    {
        $this->get('/login')->assertOk()->assertSee('name="_token"', false);
    }

    public function test_username_is_required_and_rate_limited(): void
    {
        $this->from('/login')->post('/login', ['password' => 'secret'])->assertSessionHasErrors('username');
        for ($i = 0; $i < 5; $i++) $this->post('/login', ['username' => 'missing', 'password' => 'wrong']);
        $this->from('/login')->post('/login', ['username' => 'missing', 'password' => 'wrong'])->assertSessionHasErrors('username');
    }

    public function test_protected_dashboard_requires_authentication_and_works_for_user(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertViewIs('dashboard');
    }

    public function test_authenticated_user_is_redirected_from_login_and_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/login')->assertRedirect('/dashboard');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_remember_me_sets_a_persistent_token_and_get_logout_is_not_supported(): void
    {
        $user = User::factory()->create(['remember_token' => null]);
        $this->post('/login', ['username' => $user->username, 'password' => 'password', 'remember' => '1'])->assertRedirect('/dashboard');
        $this->assertNotNull($user->fresh()->remember_token);
        $this->get('/logout')->assertStatus(405);
    }

    public function test_database_seeder_does_not_create_a_default_login_account(): void
    {
        app(DatabaseSeeder::class)->run();

        $this->assertDatabaseMissing('user', ['username' => 'perangkat']);
    }
}
