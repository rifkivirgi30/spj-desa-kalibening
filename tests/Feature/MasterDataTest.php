<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\JenisBelanja;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\JenisBelanjaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidang_is_a_fixed_seeded_master_without_crud_routes(): void
    {
        app(BidangSeeder::class)->run();
        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']));

        $this->assertSame(5, Bidang::count());
        $this->assertFalse(Route::has('master.bidang.index'));
        $this->get('/master/bidang')->assertNotFound();
        $this->get(route('kegiatan.create'))
            ->assertOk()
            ->assertSee('Penyelenggaraan Pemerintah Desa')
            ->assertSee('Penanggulangan Bencana, Keadaan Darurat, dan Mendesak');
    }

    public function test_official_spending_data_is_seeded_for_selection_but_has_no_crud_ui_or_routes(): void
    {
        app(JenisBelanjaSeeder::class)->run();
        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']));

        $this->assertFalse(Route::has('master.jenis-belanja.index'));
        $this->assertFalse(Route::has('master.jenis-belanja.store'));
        $this->get('/master/jenis-belanja')->assertNotFound();
        $this->post('/master/jenis-belanja', ['kode' => '8.1', 'nama_jenis_belanja' => 'Jenis Lokal'])
            ->assertNotFound();
        $this->get(route('kegiatan.create'))->assertOk();

        $this->assertDatabaseHas('jenis_belanja', [
            'kode' => '5.2.1.01',
            'nama_jenis_belanja' => 'Belanja Alat Tulis Kantor dan Benda Pos',
        ]);
        $this->assertDatabaseMissing('jenis_belanja', ['kode' => '5']);
    }

    public function test_official_spending_seeder_is_idempotent_and_preserves_hierarchy(): void
    {
        app(JenisBelanjaSeeder::class)->run();
        $firstCount = JenisBelanja::count();
        app(JenisBelanjaSeeder::class)->run();

        $this->assertSame($firstCount, JenisBelanja::count());
        $leaf = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        $this->assertSame(3, $leaf->level());
        $this->assertTrue($leaf->isAllocatable());
        $this->assertDatabaseHas('jenis_belanja', [
            'kode' => '5.1.1.01',
            'nama_jenis_belanja' => 'Penghasilan Tetap Kepala Desa',
        ]);
        $this->assertDatabaseHas('jenis_belanja', [
            'kode' => '5.4.1.01',
            'nama_jenis_belanja' => 'Belanja Tidak Terduga',
        ]);
        $this->assertDatabaseMissing('jenis_belanja', ['kode' => '5']);
    }
}
