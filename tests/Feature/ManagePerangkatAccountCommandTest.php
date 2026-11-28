<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class ManagePerangkatAccountCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_can_create_an_account_with_a_confirmed_hashed_password(): void
    {
        $this->artisan('perangkat:akun buat')
            ->expectsQuestion('Username akun', 'operator_baru')
            ->expectsQuestion('Nama pengguna', 'Operator Baru')
            ->expectsQuestion('Peran akun', 'perangkat_desa')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'RahasiaBaru!2026')
            ->expectsQuestion('Konfirmasi password', 'RahasiaBaru!2026')
            ->expectsOutput("Akun 'operator_baru' berhasil dibuat.")
            ->assertExitCode(0);

        $user = User::where('username', 'operator_baru')->firstOrFail();

        $this->assertSame('Operator Baru', $user->name);
        $this->assertTrue(Hash::check('RahasiaBaru!2026', $user->password));
        $this->assertNotSame('RahasiaBaru!2026', $user->password);
    }

    public function test_operator_can_reset_an_existing_account_password(): void
    {
        $user = User::factory()->create([
            'username' => 'perangkat',
            'password' => Hash::make('password'),
            'remember_token' => 'remember-token-lama',
        ]);

        $this->artisan('perangkat:akun reset-password perangkat')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'PasswordAman!2026')
            ->expectsQuestion('Konfirmasi password', 'PasswordAman!2026')
            ->expectsOutput("Password akun 'perangkat' berhasil direset.")
            ->assertExitCode(0);

        $this->assertTrue(Hash::check('PasswordAman!2026', $user->fresh()->password));
        $this->assertFalse(Hash::check('password', $user->fresh()->password));
        $this->assertNotSame('remember-token-lama', $user->fresh()->remember_token);
    }

    public function test_reset_password_revokes_an_existing_authenticated_session(): void
    {
        $user = User::factory()->create([
            'username' => 'perangkat',
            'password' => Hash::make('PasswordLama!2026'),
        ]);

        $this->post('/login', [
            'username' => 'perangkat',
            'password' => 'PasswordLama!2026',
        ])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();

        $this->artisan('perangkat:akun reset-password perangkat')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'PasswordBaru!2026')
            ->expectsQuestion('Konfirmasi password', 'PasswordBaru!2026')
            ->assertExitCode(0);

        Auth::forgetGuards();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_reset_password_revokes_a_legacy_session_without_a_password_snapshot(): void
    {
        User::factory()->create([
            'username' => 'perangkat',
            'password' => Hash::make('PasswordLama!2026'),
        ]);

        $this->post('/login', [
            'username' => 'perangkat',
            'password' => 'PasswordLama!2026',
        ])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();

        Session::forget(['managed_password_hash', 'password_hash_web']);

        $this->artisan('perangkat:akun reset-password perangkat')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'PasswordBaru!2026')
            ->expectsQuestion('Konfirmasi password', 'PasswordBaru!2026')
            ->assertExitCode(0);

        Auth::forgetGuards();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_reset_for_unknown_account_does_not_prompt_for_or_store_a_password(): void
    {
        $this->artisan('perangkat:akun reset-password tidak-ada')
            ->expectsOutput("Akun 'tidak-ada' tidak ditemukan.")
            ->assertExitCode(1);

        $this->assertDatabaseCount('user', 0);
    }

    public function test_duplicate_username_cannot_be_created_or_overwritten(): void
    {
        $existing = User::factory()->create([
            'username' => 'perangkat',
            'name' => 'Nama Lama',
            'password' => Hash::make('PasswordLama!2026'),
            'role' => 'perangkat_desa',
        ]);

        $this->artisan('perangkat:akun buat')
            ->expectsQuestion('Username akun', 'perangkat')
            ->expectsOutput('Username tersebut sudah digunakan.')
            ->assertExitCode(1);

        $this->assertSame('Nama Lama', $existing->fresh()->name);
        $this->assertTrue(Hash::check('PasswordLama!2026', $existing->fresh()->password));
        $this->assertDatabaseCount('user', 1);
    }

    public function test_password_must_meet_minimum_length_and_match_confirmation(): void
    {
        $user = User::factory()->create([
            'username' => 'perangkat',
            'password' => Hash::make('PasswordLama!2026'),
        ]);

        $this->artisan('perangkat:akun reset-password perangkat')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'short')
            ->expectsOutput('Password baru minimal 12 karakter.')
            ->assertExitCode(1);

        $this->assertTrue(Hash::check('PasswordLama!2026', $user->fresh()->password));

        $this->artisan('perangkat:akun reset-password perangkat')
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'PasswordBaru!2026')
            ->expectsQuestion('Konfirmasi password', 'TidakSama!2026')
            ->expectsOutput('Konfirmasi password tidak cocok.')
            ->assertExitCode(1);

        $this->assertTrue(Hash::check('PasswordLama!2026', $user->fresh()->password));
    }
}
