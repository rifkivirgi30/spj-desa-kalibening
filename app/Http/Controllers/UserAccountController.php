<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAccountController extends Controller
{
    private const ROLES = ['perangkat_desa', 'sekretaris_desa', 'kepala_desa'];

    public function index(): View
    {
        $canManageAccounts = auth()->user()->isAccountManager()
            && (bool) auth()->user()->kode_pemulihan;

        return view('akun.index', [
            'users' => $canManageAccounts ? User::query()->orderBy('name')->get() : collect(),
            'roles' => self::ROLES,
            'canManageAccounts' => $canManageAccounts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAccountManager(), 403);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:user,username'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        $temporaryPassword = Str::password(16);

        User::create([
            ...$validated,
            'password' => Hash::make($temporaryPassword),
        ]);

        return back()->with('temporary_password', [
            'username' => $validated['username'],
            'password' => $temporaryPassword,
            'message' => 'Akun berhasil dibuat. Sampaikan kata sandi sementara ini langsung kepada pemilik akun.',
        ]);
    }

    public function edit(User $user): View
    {
        abort_unless(auth()->user()->isAccountManager(), 403);

        return view('akun.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAccountManager(), 403);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('user', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user->fill($validated)->save();

        return redirect()->route('akun.index')->with('status', "Data akun '{$user->username}' berhasil diperbarui.");
    }

    public function showRecoveryForm(Request $request): View
    {
        $userId = $request->session()->get('recovery_user_id');
        $verifiedAt = $request->session()->get('recovery_verified_at');
        $recoveryUser = null;

        if (is_numeric($userId) && is_numeric($verifiedAt) && now()->timestamp - (int) $verifiedAt <= 600) {
            $recoveryUser = User::query()->select(['user_id', 'username'])->find((int) $userId);
        }

        if (! $recoveryUser) {
            $this->clearRecoverySession($request);
        }

        return view('auth.forgot-password-info', [
            'recoveryVerified' => $recoveryUser !== null,
            'recoveryUsername' => $recoveryUser?->username,
        ]);
    }

    public function verifyRecoveryCode(Request $request): RedirectResponse
    {
        $this->clearRecoverySession($request);

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:20'],
            'kode_pemulihan' => ['required', 'string', 'min:12', 'max:72'],
        ], [
            'kode_pemulihan.min' => 'Kode pemulihan yang dimasukkan tidak sesuai.',
        ]);

        $key = 'account-recovery:'.Str::transliterate(Str::lower($validated['username'])).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['username' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }

        $user = User::where('username', $validated['username'])->first();
        $validCode = $user && $user->kode_pemulihan
            && Hash::check($validated['kode_pemulihan'], $user->kode_pemulihan);

        if (! $validCode) {
            RateLimiter::hit($key, 600);

            return back()->withErrors(['username' => 'Username atau kode pemulihan tidak sesuai.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put([
            'recovery_user_id' => $user->id,
            'recovery_verified_at' => now()->timestamp,
            'recovery_password_hash' => $user->getAuthPassword(),
            'recovery_code_hash' => $user->kode_pemulihan,
        ]);

        return redirect()->route('password.request');
    }

    public function resetForgottenPassword(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('recovery_user_id');
        $verifiedAt = $request->session()->get('recovery_verified_at');
        $user = is_numeric($userId) && is_numeric($verifiedAt) && now()->timestamp - (int) $verifiedAt <= 600
            ? User::find((int) $userId)
            : null;

        $passwordHash = $request->session()->get('recovery_password_hash');
        $codeHash = $request->session()->get('recovery_code_hash');

        if (! $user || ! is_string($passwordHash) || ! is_string($codeHash)
            || ! hash_equals($passwordHash, $user->getAuthPassword())
            || ! hash_equals($codeHash, (string) $user->kode_pemulihan)) {
            $this->clearRecoverySession($request);

            return redirect()->route('password.request')->withErrors([
                'username' => 'Verifikasi kedaluwarsa atau akun berubah. Masukkan kembali username dan kode pemulihan.',
            ]);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:12', 'max:255', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (Hash::check($validated['password'], $user->kode_pemulihan)) {
            return back()->withErrors(['password' => 'Kata sandi baru harus berbeda dari kode pemulihan.']);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ]);
        $user->rotateRememberTokenIfSet();
        $user->save();

        $this->clearRecoverySession($request);

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
    }

    public function cancelPasswordRecovery(Request $request): RedirectResponse
    {
        $this->clearRecoverySession($request);

        return redirect()->route('password.request');
    }

    private function clearRecoverySession(Request $request): void
    {
        $request->session()->forget([
            'recovery_user_id',
            'recovery_verified_at',
            'recovery_password_hash',
            'recovery_code_hash',
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isAccountManager(), 403);
        abort_if($user->is(auth()->user()), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        abort_if($user->pengelola_akun, 422, 'Akun pengelola tidak dapat dihapus.');

        if ($user->role === 'perangkat_desa'
            && User::where('role', 'perangkat_desa')->count() <= 1) {
            return redirect()->route('akun.index')->withErrors([
                'account' => 'Akun Perangkat Desa terakhir tidak dapat dihapus agar pengelolaan akun tetap tersedia.',
            ]);
        }

        $username = $user->username;
        $user->delete();

        return redirect()->route('akun.index')->with('status', "Akun '{$username}' berhasil dihapus.");
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min' => 'Kata sandi baru minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($request->string('password')->toString()),
        ]);
        $user->rotateRememberTokenIfSet();
        $user->save();

        $request->session()->put('managed_password_hash', $user->getAuthPassword());

        return redirect()->route('akun.index')->with('status', 'Kata sandi berhasil diperbarui.');
    }

    public function setupSecurity(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed', 'different:current_password'],
            'kode_pemulihan' => ['required', 'string', 'min:12', 'max:72', 'confirmed', 'different:password'],
        ], [
            'current_password.current_password' => 'Kata sandi awal tidak sesuai.',
            'password.min' => 'Kata sandi baru minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi awal.',
            'kode_pemulihan.min' => 'Kode pemulihan minimal 12 karakter.',
            'kode_pemulihan.confirmed' => 'Konfirmasi kode pemulihan tidak cocok.',
            'kode_pemulihan.different' => 'Kode pemulihan harus berbeda dari kata sandi baru.',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'kode_pemulihan' => Hash::make($validated['kode_pemulihan']),
        ]);
        $user->rotateRememberTokenIfSet();
        $user->save();

        $request->session()->put('managed_password_hash', $user->getAuthPassword());

        return redirect()->route('dashboard')->with('status', 'Kata sandi dan kode pemulihan berhasil disimpan.');
    }

    public function updateRecoveryCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recovery_current_password' => ['required', 'current_password'],
            'kode_pemulihan' => ['required', 'string', 'min:12', 'max:72', 'confirmed', 'different:recovery_current_password'],
        ], [
            'recovery_current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'kode_pemulihan.min' => 'Kode pemulihan minimal 12 karakter.',
            'kode_pemulihan.confirmed' => 'Konfirmasi kode pemulihan tidak cocok.',
            'kode_pemulihan.different' => 'Kode pemulihan harus berbeda dari kata sandi saat ini.',
        ]);

        $request->user()->forceFill([
            'kode_pemulihan' => Hash::make($validated['kode_pemulihan']),
        ])->save();

        return redirect()->route('akun.index')->with('status', 'Kode pemulihan berhasil disimpan. Simpan kode tersebut di tempat aman.');
    }
}
