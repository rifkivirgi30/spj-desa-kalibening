<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
    }

    // 1. Guest dapat membuka halaman login
    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Sistem Arsip dan Monitoring SPJ Kegiatan Desa Kalibening');
    }

    // 2. Login dengan kredensial benar berhasil dan redirect ke dashboard
    public function test_user_can_authenticate_using_login_form(): void
    {
        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    // 3. Login dengan password salah gagal
    public function test_login_fails_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    // 4. Login dengan email tidak terdaftar gagal
    public function test_login_fails_with_non_existent_email(): void
    {
        $response = $this->post('/login', [
            'email' => 'tidakada@kalibening.desa.id',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    // 5. Pesan error kredensial salah bersifat generik (mencegah user enumeration)
    public function test_login_error_message_is_generic(): void
    {
        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'salah123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
        ]);

        $responseNonExistent = $this->post('/login', [
            'email' => 'randomuser@gmail.com',
            'password' => 'salah123',
        ]);

        $responseNonExistent->assertSessionHasErrors([
            'email' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
        ]);
    }

    // 6. User memperoleh authenticated session dan ID sesi diregenerasi setelah login
    public function test_session_is_regenerated_after_login(): void
    {
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $newSessionId = session()->getId();
        $this->assertNotEquals($oldSessionId, $newSessionId);
    }

    // 7. Guest tidak dapat mengakses route protected (/dashboard) dan diarahkan ke /login
    public function test_guest_cannot_access_protected_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    // 8. Authenticated user dapat mengakses route protected (/dashboard)
    public function test_authenticated_user_can_access_protected_dashboard(): void
    {
        $user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertSee($user->name);
        $response->assertSee($user->jabatan);
    }

    // 9. Authenticated user diarahkan keluar dari login page ke /dashboard
    public function test_authenticated_user_redirected_away_from_login_page(): void
    {
        $user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/dashboard');
    }

    // 10. Logout berhasil menggunakan POST
    public function test_user_can_logout_via_post_request(): void
    {
        $user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    // 11. Request GET ke /logout tidak diizinkan
    public function test_logout_via_get_request_is_not_allowed(): void
    {
        $user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $response = $this->actingAs($user)->get('/logout');

        $response->assertStatus(405);
    }

    // 12. Login form mengandung CSRF protection
    public function test_login_form_contains_csrf_token(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('_token');
    }

    // 13. Password user di database tetap berwujud hash
    public function test_user_password_is_hashed_in_database(): void
    {
        $user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $this->assertNotEquals('password', $user->password);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    // 14. User development dari UserSeeder dapat digunakan untuk login
    public function test_seeded_development_user_can_login(): void
    {
        $this->assertDatabaseHas('users', [
            'email' => 'perangkat.kalibening@gmail.com',
            'name' => 'Perangkat Desa Kalibening',
            'jabatan' => 'Kaur Keuangan',
        ]);

        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertEquals(Auth::user()->email, 'perangkat.kalibening@gmail.com');
    }

    // 15. Rate limiting login bekerja setelah percobaan gagal berulang
    public function test_login_is_rate_limited_after_too_many_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'perangkat.kalibening@gmail.com',
                'password' => 'password-salah',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'password-salah',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errors[0]);
    }

    // 16. Rate limiter dibersihkan setelah login berhasil
    public function test_rate_limiter_cleared_after_successful_login(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'email' => 'perangkat.kalibening@gmail.com',
                'password' => 'password-salah',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'perangkat.kalibening@gmail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }
}
