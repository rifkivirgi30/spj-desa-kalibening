<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManagePerangkatAccount extends Command
{
    protected $signature = 'perangkat:akun {aksi : daftar, buat, reset-password, atau tetapkan-pengelola} {username? : Username akun}';

    protected $description = 'Buat akun pengguna atau reset password melalui terminal';

    private const MINIMUM_PASSWORD_LENGTH = 12;

    public function handle(): int
    {
        return match ($this->argument('aksi')) {
            'buat' => $this->createAccount(),
            'daftar' => $this->listAccounts(),
            'reset-password' => $this->resetPassword(),
            'tetapkan-pengelola' => $this->setAccountManager(),
            default => $this->invalidAction(),
        };
    }

    private function listAccounts(): int
    {
        $this->table(
            ['Username', 'Nama', 'Role', 'Pengelola Akun'],
            User::query()->orderBy('user_id')->get()->map(fn (User $user): array => [
                $user->username,
                $user->name,
                $user->role,
                $user->pengelola_akun ? 'Ya' : 'Tidak',
            ])->all()
        );

        return self::SUCCESS;
    }

    private function setAccountManager(): int
    {
        $username = trim((string) $this->argument('username'));
        $user = User::where('username', $username)->first();

        if ($user === null) {
            $this->error("Akun '{$username}' tidak ditemukan.");

            return self::FAILURE;
        }

        if (! $user->hasRole('perangkat_desa')) {
            $this->error('Pengelola akun harus menggunakan role Perangkat Desa.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($user): void {
            User::query()->update(['pengelola_akun' => false]);
            $user->forceFill(['pengelola_akun' => true])->save();
        });

        $this->info("Akun '{$username}' sekarang menjadi satu-satunya pengelola akun.");

        return self::SUCCESS;
    }

    private function createAccount(): int
    {
        $username = trim((string) $this->ask('Username akun'));

        if ($username === '' || mb_strlen($username) > 20) {
            $this->error('Username wajib diisi dan maksimal 20 karakter.');

            return self::FAILURE;
        }

        if (User::where('username', $username)->exists()) {
            $this->error('Username tersebut sudah digunakan.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama pengguna'));

        if ($name === '' || mb_strlen($name) > 255) {
            $this->error('Nama pengguna wajib diisi dan maksimal 255 karakter.');

            return self::FAILURE;
        }

        $role = $this->choice('Peran akun', ['perangkat_desa', 'sekretaris_desa', 'kepala_desa'], 0);

        $password = $this->promptConfirmedPassword();

        if ($password === null) {
            return self::FAILURE;
        }

        User::create([
            'username' => $username,
            'name' => $name,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        $this->info("Akun '{$username}' berhasil dibuat.");

        return self::SUCCESS;
    }

    private function resetPassword(): int
    {
        $username = trim((string) $this->argument('username'));

        if ($username === '') {
            $this->error('Username akun wajib diberikan untuk reset password.');

            return self::FAILURE;
        }

        $user = User::where('username', $username)->first();

        if ($user === null) {
            $this->error("Akun '{$username}' tidak ditemukan.");

            return self::FAILURE;
        }

        $password = $this->promptConfirmedPassword();

        if ($password === null) {
            return self::FAILURE;
        }

        $user->password = Hash::make($password);
        $user->kode_pemulihan = null;
        $user->rotateRememberTokenIfSet();
        $user->save();

        $this->info("Password akun '{$username}' berhasil direset.");

        return self::SUCCESS;
    }

    private function promptConfirmedPassword(): ?string
    {
        $password = $this->secret('Password baru (minimal 12 karakter)');

        if (! is_string($password) || mb_strlen($password) < self::MINIMUM_PASSWORD_LENGTH) {
            $this->error('Password baru minimal 12 karakter.');

            return null;
        }

        $confirmation = $this->secret('Konfirmasi password');

        if (! is_string($confirmation) || ! hash_equals($password, $confirmation)) {
            $this->error('Konfirmasi password tidak cocok.');

            return null;
        }

        return $password;
    }

    private function invalidAction(): int
    {
        $this->error('Aksi tidak dikenal. Gunakan "daftar", "buat", "reset-password", atau "tetapkan-pengelola".');

        return self::FAILURE;
    }
}
