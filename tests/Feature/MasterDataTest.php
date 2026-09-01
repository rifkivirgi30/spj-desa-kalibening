<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TemplateKelengkapan;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\JenisBelanjaSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);
        $this->seed(JenisBelanjaSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->first();
    }

    // A. Authentication Protection
    public function test_guest_cannot_access_bidang_index(): void
    {
        $response = $this->get('/master/bidang');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_bidang_create(): void
    {
        $response = $this->get('/master/bidang/create');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_jenis_belanja_index(): void
    {
        $response = $this->get('/master/jenis-belanja');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_jenis_belanja_create(): void
    {
        $response = $this->get('/master/jenis-belanja/create');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_template_index(): void
    {
        $response = $this->get('/master/template-kelengkapan');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_template_create(): void
    {
        $response = $this->get('/master/template-kelengkapan/create');
        $response->assertRedirect('/login');
    }

    // B. Bidang CRUD
    public function test_authenticated_user_can_view_bidang_index(): void
    {
        $response = $this->actingAs($this->user)->get('/master/bidang');
        $response->assertStatus(200);
        $response->assertViewIs('master.bidang.index');
        $response->assertSee('Pemerintahan');
        $response->assertSee('Insidental');
    }

    public function test_authenticated_user_can_view_bidang_create(): void
    {
        $response = $this->actingAs($this->user)->get('/master/bidang/create');
        $response->assertStatus(200);
        $response->assertViewIs('master.bidang.create');
    }

    public function test_authenticated_user_can_store_valid_bidang(): void
    {
        $response = $this->actingAs($this->user)->post('/master/bidang', [
            'nama_bidang' => 'Bidang Penanggulangan Bencana',
            'deskripsi' => 'Deskripsi bidang penanggulangan bencana desa',
        ]);

        $response->assertRedirect(route('master.bidang.index'));
        $this->assertDatabaseHas('bidangs', [
            'nama_bidang' => 'Bidang Penanggulangan Bencana',
        ]);
    }

    public function test_store_bidang_requires_nama_bidang(): void
    {
        $response = $this->actingAs($this->user)->post('/master/bidang', [
            'nama_bidang' => '',
            'deskripsi' => 'Deskripsi tanpa nama',
        ]);

        $response->assertSessionHasErrors('nama_bidang');
    }

    public function test_store_bidang_requires_unique_nama_bidang(): void
    {
        $response = $this->actingAs($this->user)->post('/master/bidang', [
            'nama_bidang' => 'Pemerintahan',
            'deskripsi' => 'Duplikat nama bidang',
        ]);

        $response->assertSessionHasErrors('nama_bidang');
    }

    public function test_authenticated_user_can_view_bidang_edit(): void
    {
        $bidang = Bidang::first();

        $response = $this->actingAs($this->user)->get("/master/bidang/{$bidang->id}/edit");
        $response->assertStatus(200);
        $response->assertViewIs('master.bidang.edit');
        $response->assertSee($bidang->nama_bidang);
    }

    public function test_authenticated_user_can_update_bidang(): void
    {
        $bidang = Bidang::create([
            'nama_bidang' => 'Bidang Uji Update',
            'deskripsi' => 'Sebelum update',
        ]);

        $response = $this->actingAs($this->user)->put("/master/bidang/{$bidang->id}", [
            'nama_bidang' => 'Bidang Hasil Update',
            'deskripsi' => 'Setelah update',
        ]);

        $response->assertRedirect(route('master.bidang.index'));
        $this->assertDatabaseHas('bidangs', [
            'id' => $bidang->id,
            'nama_bidang' => 'Bidang Hasil Update',
        ]);
    }

    public function test_update_bidang_unique_validation_ignores_own_record(): void
    {
        $bidang = Bidang::where('nama_bidang', 'Pemerintahan')->first();

        $response = $this->actingAs($this->user)->put("/master/bidang/{$bidang->id}", [
            'nama_bidang' => 'Pemerintahan',
            'deskripsi' => 'Deskripsi diperbarui tanpa ubah nama',
        ]);

        $response->assertRedirect(route('master.bidang.index'));
        $this->assertDatabaseHas('bidangs', [
            'id' => $bidang->id,
            'deskripsi' => 'Deskripsi diperbarui tanpa ubah nama',
        ]);
    }

    public function test_authenticated_user_can_delete_unused_bidang(): void
    {
        $bidang = Bidang::create([
            'nama_bidang' => 'Bidang Sementara',
            'deskripsi' => 'Akan dihapus',
        ]);

        $response = $this->actingAs($this->user)->delete("/master/bidang/{$bidang->id}");

        $response->assertRedirect(route('master.bidang.index'));
        $this->assertDatabaseMissing('bidangs', [
            'id' => $bidang->id,
        ]);
    }

    public function test_delete_bidang_used_in_kegiatan_is_prevented(): void
    {
        $bidang = Bidang::first();

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Pos Ronda',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/master/bidang/{$bidang->id}");

        $response->assertRedirect(route('master.bidang.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('bidangs', [
            'id' => $bidang->id,
        ]);
    }

    // C. Jenis Belanja CRUD
    public function test_authenticated_user_can_view_jenis_belanja_index(): void
    {
        $response = $this->actingAs($this->user)->get('/master/jenis-belanja');

        $response->assertStatus(200);
        $response->assertViewIs('master.jenis_belanja.index');
        $response->assertSee('Belanja ATK');
        $response->assertSee('Belanja Material');
    }

    public function test_authenticated_user_can_store_jenis_belanja(): void
    {
        $response = $this->actingAs($this->user)->post('/master/jenis-belanja', [
            'nama_jenis_belanja' => 'Belanja Jasa Swakelola',
            'deskripsi' => 'Pengeluaran untuk insentif pekerja desa',
        ]);

        $response->assertRedirect(route('master.jenis-belanja.index'));
        $this->assertDatabaseHas('jenis_belanjas', [
            'nama_jenis_belanja' => 'Belanja Jasa Swakelola',
        ]);
    }

    public function test_store_jenis_belanja_requires_nama(): void
    {
        $response = $this->actingAs($this->user)->post('/master/jenis-belanja', [
            'nama_jenis_belanja' => '',
        ]);

        $response->assertSessionHasErrors('nama_jenis_belanja');
    }

    public function test_store_jenis_belanja_requires_unique_nama(): void
    {
        $response = $this->actingAs($this->user)->post('/master/jenis-belanja', [
            'nama_jenis_belanja' => 'Belanja ATK',
        ]);

        $response->assertSessionHasErrors('nama_jenis_belanja');
    }

    public function test_authenticated_user_can_update_jenis_belanja(): void
    {
        $jb = JenisBelanja::where('nama_jenis_belanja', 'Belanja ATK')->first();

        $response = $this->actingAs($this->user)->put("/master/jenis-belanja/{$jb->id}", [
            'nama_jenis_belanja' => 'Belanja ATK Kantor Desa',
            'deskripsi' => 'Diperbarui',
        ]);

        $response->assertRedirect(route('master.jenis-belanja.index'));
        $this->assertDatabaseHas('jenis_belanjas', [
            'id' => $jb->id,
            'nama_jenis_belanja' => 'Belanja ATK Kantor Desa',
        ]);
    }

    public function test_update_jenis_belanja_unique_validation_ignores_own_record(): void
    {
        $jb = JenisBelanja::where('nama_jenis_belanja', 'Belanja Cetak')->first();

        $response = $this->actingAs($this->user)->put("/master/jenis-belanja/{$jb->id}", [
            'nama_jenis_belanja' => 'Belanja Cetak',
            'deskripsi' => 'Update deskripsi cetak',
        ]);

        $response->assertRedirect(route('master.jenis-belanja.index'));
        $this->assertDatabaseHas('jenis_belanjas', [
            'id' => $jb->id,
            'deskripsi' => 'Update deskripsi cetak',
        ]);
    }

    public function test_authenticated_user_can_delete_unused_jenis_belanja(): void
    {
        $jb = JenisBelanja::create([
            'nama_jenis_belanja' => 'Belanja Sewa Alat',
        ]);

        $response = $this->actingAs($this->user)->delete("/master/jenis-belanja/{$jb->id}");

        $response->assertRedirect(route('master.jenis-belanja.index'));
        $this->assertDatabaseMissing('jenis_belanjas', [
            'id' => $jb->id,
        ]);
    }

    public function test_delete_jenis_belanja_allocated_to_kegiatan_is_prevented(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pelatihan Posyandu',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
        $jb = JenisBelanja::first();

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/master/jenis-belanja/{$jb->id}");

        $response->assertRedirect(route('master.jenis-belanja.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('jenis_belanjas', [
            'id' => $jb->id,
        ]);
    }

    // D. Template Kelengkapan CRUD
    public function test_authenticated_user_can_view_template_index(): void
    {
        $response = $this->actingAs($this->user)->get('/master/template-kelengkapan');

        $response->assertStatus(200);
        $response->assertViewIs('master.template_kelengkapan.index');
        $response->assertSee('Nota/Kuitansi');
        $response->assertSee('Kuitansi Transportasi');
    }

    public function test_authenticated_user_can_view_template_create(): void
    {
        $response = $this->actingAs($this->user)->get('/master/template-kelengkapan/create');

        $response->assertStatus(200);
        $response->assertViewIs('master.template_kelengkapan.create');
    }

    public function test_authenticated_user_can_store_valid_template(): void
    {
        $jb = JenisBelanja::first();

        $response = $this->actingAs($this->user)->post('/master/template-kelengkapan', [
            'jenis_belanja_id' => $jb->id,
            'nama_dokumen' => 'Surat Jalan Pengiriman Material',
            'deskripsi' => 'Bukti penyerahan barang dari toko',
            'is_wajib' => '1',
            'urutan' => 10,
        ]);

        $response->assertRedirect(route('master.template-kelengkapan.index'));
        $this->assertDatabaseHas('template_kelengkapans', [
            'jenis_belanja_id' => $jb->id,
            'nama_dokumen' => 'Surat Jalan Pengiriman Material',
            'is_wajib' => true,
            'urutan' => 10,
        ]);
    }

    public function test_store_template_requires_valid_jenis_belanja_id(): void
    {
        $response = $this->actingAs($this->user)->post('/master/template-kelengkapan', [
            'jenis_belanja_id' => 99999,
            'nama_dokumen' => 'Dokumen Test',
            'urutan' => 1,
        ]);

        $response->assertSessionHasErrors('jenis_belanja_id');
    }

    public function test_store_template_requires_nama_dokumen(): void
    {
        $jb = JenisBelanja::first();

        $response = $this->actingAs($this->user)->post('/master/template-kelengkapan', [
            'jenis_belanja_id' => $jb->id,
            'nama_dokumen' => '',
            'urutan' => 1,
        ]);

        $response->assertSessionHasErrors('nama_dokumen');
    }

    public function test_store_template_requires_valid_urutan(): void
    {
        $jb = JenisBelanja::first();

        $response = $this->actingAs($this->user)->post('/master/template-kelengkapan', [
            'jenis_belanja_id' => $jb->id,
            'nama_dokumen' => 'Dokumen Urutan 0',
            'urutan' => 0,
        ]);

        $response->assertSessionHasErrors('urutan');
    }

    public function test_authenticated_user_can_update_template(): void
    {
        $template = TemplateKelengkapan::first();

        $response = $this->actingAs($this->user)->put("/master/template-kelengkapan/{$template->id}", [
            'jenis_belanja_id' => $template->jenis_belanja_id,
            'nama_dokumen' => 'Nama Dokumen Diperbarui',
            'deskripsi' => 'Deskripsi baru',
            'is_wajib' => '0',
            'urutan' => 99,
        ]);

        $response->assertRedirect(route('master.template-kelengkapan.index'));
        $this->assertDatabaseHas('template_kelengkapans', [
            'id' => $template->id,
            'nama_dokumen' => 'Nama Dokumen Diperbarui',
            'is_wajib' => false,
            'urutan' => 99,
        ]);
    }

    public function test_authenticated_user_can_delete_template(): void
    {
        $template = TemplateKelengkapan::create([
            'jenis_belanja_id' => JenisBelanja::first()->id,
            'nama_dokumen' => 'Dokumen Hapus',
            'urutan' => 50,
        ]);

        $response = $this->actingAs($this->user)->delete("/master/template-kelengkapan/{$template->id}");

        $response->assertRedirect(route('master.template-kelengkapan.index'));
        $this->assertDatabaseMissing('template_kelengkapans', [
            'id' => $template->id,
        ]);
    }

    // E. Regression Check
    public function test_seeded_data_and_authentication_remain_intact(): void
    {
        $this->assertEquals(5, Bidang::count());
        $this->assertEquals(5, JenisBelanja::count());
        $this->assertGreaterThanOrEqual(17, TemplateKelengkapan::count());

        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pembangunan']);
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemberdayaan Masyarakat — Fokus Lembaga Masyarakat Desa']);
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemberdayaan Masyarakat — Fokus Masyarakat']);
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Insidental']);
    }
}
