<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_correct_recovery_code_opens_second_step_and_password_can_be_reset(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'password' => Hash::make('PasswordLama!2026'),
            'kode_pemulihan' => Hash::make('KodeRahasiaAman!2026'),
        ]);
        $this->assertNull($user->remember_token);

        $this->get(route('password.request'))->assertOk()->assertSee('Verifikasi Akun');
        $this->post(route('password.recovery.verify'), [
            'username' => $user->username,
            'kode_pemulihan' => 'KodeRahasiaAman!2026',
        ])->assertRedirect(route('password.request'));

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee('operator');

        $this->post(route('password.recovery.reset'), [
            'password' => 'PasswordBaruAman!2026',
            'password_confirmation' => 'PasswordBaruAman!2026',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('PasswordBaruAman!2026', $user->fresh()->password));
        $this->assertTrue(Hash::check('KodeRahasiaAman!2026', $user->fresh()->kode_pemulihan));
        $this->assertNull($user->fresh()->remember_token, 'Password reset must not create a remember token when none existed.');
        $this->post(route('login.store'), [
            'username' => 'operator',
            'password' => 'PasswordBaruAman!2026',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_invalid_recovery_code_does_not_open_reset_step_or_change_password(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'password' => Hash::make('PasswordLama!2026'),
        ]);

        $this->from(route('password.request'))->post(route('password.recovery.verify'), [
            'username' => $user->username,
            'kode_pemulihan' => 'KodePemulihanSalah!2026',
        ])->assertSessionHasErrors('username');

        $this->get(route('password.request'))->assertOk()->assertSee('Verifikasi Akun');
        $this->assertTrue(Hash::check('PasswordLama!2026', $user->fresh()->password));
    }

    public function test_recovery_verification_expires_after_ten_minutes(): void
    {
        $user = User::factory()->create(['username' => 'operator']);

        $this->post(route('password.recovery.verify'), [
            'username' => $user->username,
            'kode_pemulihan' => 'KodePemulihanUji!2026',
        ])->assertRedirect(route('password.request'));

        $this->travel(11)->minutes();
        $this->get(route('password.request'))->assertOk()->assertSee('Verifikasi Akun');
        $this->post(route('password.recovery.reset'), [
            'password' => 'PasswordBaruAman!2026',
            'password_confirmation' => 'PasswordBaruAman!2026',
        ])->assertRedirect(route('password.request'));

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_reset_requires_confirmation_and_password_different_from_recovery_code(): void
    {
        $user = User::factory()->create(['username' => 'operator']);
        $this->post(route('password.recovery.verify'), [
            'username' => $user->username,
            'kode_pemulihan' => 'KodePemulihanUji!2026',
        ]);

        $this->post(route('password.recovery.reset'), [
            'password' => 'KodePemulihanUji!2026',
            'password_confirmation' => 'KodePemulihanUji!2026',
        ])->assertSessionHasErrors('password');

        $this->post(route('password.recovery.reset'), [
            'password' => 'PasswordBaruAman!2026',
            'password_confirmation' => 'PasswordTidakSama!2026',
        ])->assertSessionHasErrors('password');
    }

    public function test_new_account_must_set_password_and_recovery_code_before_using_system(): void
    {
        $user = User::factory()->create([
            'username' => 'akunbaru',
            'password' => Hash::make('PasswordAwal!2026'),
            'kode_pemulihan' => null,
        ]);

        $this->post(route('login.store'), [
            'username' => 'akunbaru',
            'password' => 'PasswordAwal!2026',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertRedirect(route('akun.index'));
        $this->get(route('akun.index'))->assertOk()->assertSee('pengaturan awal');

        $this->put(route('akun.security.setup'), [
            'current_password' => 'PasswordAwal!2026',
            'password' => 'PasswordBaruAman!2026',
            'password_confirmation' => 'PasswordBaruAman!2026',
            'kode_pemulihan' => 'KodeRahasiaAman!2026',
            'kode_pemulihan_confirmation' => 'KodeRahasiaAman!2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->kode_pemulihan);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_account_manager_can_create_account_and_receives_one_time_temporary_password(): void
    {
        $manager = User::factory()->create([
            'role' => 'perangkat_desa',
            'pengelola_akun' => true,
        ]);

        $response = $this->actingAs($manager)->post(route('akun.store'), [
            'username' => 'sekdes_baru',
            'name' => 'Sekretaris Baru',
            'role' => 'sekretaris_desa',
        ])->assertRedirect();

        $temporaryPassword = $response->getSession()->get('temporary_password.password');
        $this->assertIsString($temporaryPassword);
        $this->assertNotEmpty($temporaryPassword);

        $created = User::where('username', 'sekdes_baru')->firstOrFail();
        $this->assertSame('sekretaris_desa', $created->role);
        $this->assertNull($created->kode_pemulihan);
        $this->assertTrue(Hash::check($temporaryPassword, $created->password));
    }

    public function test_account_manager_can_edit_account_identity_but_cannot_change_its_role(): void
    {
        $manager = User::factory()->create(['role' => 'perangkat_desa', 'pengelola_akun' => true]);
        $target = User::factory()->create(['username' => 'sekdes_lama', 'role' => 'sekretaris_desa']);

        $this->actingAs($manager)->put(route('akun.update', $target), [
            'username' => 'sekdes_baru',
            'name' => 'Sekretaris Diperbarui',
            'role' => 'kepala_desa',
        ])->assertRedirect(route('akun.index'));

        $this->assertSame('sekdes_baru', $target->fresh()->username);
        $this->assertSame('Sekretaris Diperbarui', $target->fresh()->name);
        $this->assertSame('sekretaris_desa', $target->fresh()->role);
    }

    public function test_account_manager_can_delete_other_account_but_not_self(): void
    {
        $manager = User::factory()->create(['role' => 'perangkat_desa', 'pengelola_akun' => true]);
        $target = User::factory()->create(['role' => 'kepala_desa']);
        $this->actingAs($manager);

        $this->delete(route('akun.destroy', $manager))->assertStatus(422);
        $this->assertDatabaseHas('user', ['user_id' => $manager->user_id]);

        $this->delete(route('akun.destroy', $target))->assertRedirect(route('akun.index'));
        $this->assertDatabaseMissing('user', ['user_id' => $target->user_id]);
    }

    public function test_non_manager_cannot_create_edit_or_delete_accounts(): void
    {
        $regularUser = User::factory()->create(['role' => 'perangkat_desa', 'pengelola_akun' => false]);
        $target = User::factory()->create(['role' => 'kepala_desa']);

        $this->actingAs($regularUser)->post(route('akun.store'), [
            'username' => 'akun_baru',
            'name' => 'Akun Baru',
            'role' => 'perangkat_desa',
        ])->assertForbidden();

        $this->put(route('akun.update', $target), [
            'username' => 'diubah',
            'name' => 'Nama Diubah',
        ])->assertForbidden();
        $this->delete(route('akun.destroy', $target))->assertForbidden();
        $this->assertDatabaseHas('user', ['user_id' => $target->user_id, 'username' => $target->username]);
    }

    public function test_changing_password_preserves_a_null_remember_token(): void
    {
        $user = User::factory()->create([
            'role' => 'perangkat_desa',
            'password' => Hash::make('PasswordLama!2026'),
            'remember_token' => null,
        ]);
        $this->assertNull($user->remember_token);

        $this->actingAs($user)->put(route('akun.password.update'), [
            'current_password' => 'PasswordLama!2026',
            'password' => 'PasswordBaruAman!2026',
            'password_confirmation' => 'PasswordBaruAman!2026',
        ])->assertRedirect(route('akun.index'));

        $this->assertNull($user->fresh()->remember_token);
    }
}
