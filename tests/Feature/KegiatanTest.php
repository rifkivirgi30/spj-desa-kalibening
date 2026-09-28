<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\FotoDokumentasi;
use App\Models\Kegiatan;
use App\Models\TahapDokumentasi;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->first();
    }

    // 1. Authentication Protection
    public function test_guest_cannot_access_kegiatan_index(): void
    {
        $response = $this->get('/kegiatan');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_kegiatan_create(): void
    {
        $response = $this->get('/kegiatan/create');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_kegiatan_show(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Test Guest',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$kegiatan->id}");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_kegiatan_edit(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Test Guest Edit',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$kegiatan->id}/edit");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_store_kegiatan(): void
    {
        $response = $this->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Unauthorized',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('kegiatans', ['nama_kegiatan' => 'Kegiatan Unauthorized']);
    }

    public function test_guest_cannot_update_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Sebelum Update',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->put("/kegiatan/{$kegiatan->id}", [
            'nama_kegiatan' => 'Kegiatan Setelah Update',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'Berlangsung',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('kegiatans', ['nama_kegiatan' => 'Kegiatan Sebelum Update']);
    }

    public function test_guest_cannot_delete_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Test Delete',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->delete("/kegiatan/{$kegiatan->id}");

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('kegiatans', ['id' => $kegiatan->id]);
    }

    public function test_guest_cannot_archive_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Test Archive',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->post("/kegiatan/{$kegiatan->id}/archive");

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('kegiatans', ['id' => $kegiatan->id, 'is_archived' => false]);
    }

    // 2. CRUD Operations
    public function test_authenticated_user_can_view_kegiatan_index(): void
    {
        $response = $this->actingAs($this->user)->get('/kegiatan');

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.index');
    }

    public function test_authenticated_user_can_view_kegiatan_create(): void
    {
        $response = $this->actingAs($this->user)->get('/kegiatan/create');

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.create');
        $response->assertSee('Pemerintahan');
    }

    public function test_authenticated_user_can_store_valid_kegiatan(): void
    {
        $bidang = Bidang::first();

        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Pembangunan Talud Desa Kalibening',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 10000000,
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-04-15',
            'status_kegiatan' => 'Berlangsung',
            'deskripsi' => 'Penguatan tebing sungai dusun Krajan',
        ]);

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Pembangunan Talud Desa Kalibening')->first();
        $this->assertNotNull($kegiatan);
        $response->assertRedirect(route('kegiatan.show', $kegiatan));

        $this->assertDatabaseHas('kegiatans', [
            'id' => $kegiatan->id,
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
            'is_archived' => false,
        ]);
    }

    public function test_authenticated_user_can_view_kegiatan_show(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Detail Pelatihan Komputer Desa',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-02-01',
            'tanggal_selesai' => '2026-02-05',
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$kegiatan->id}");

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.show');
        $response->assertSee('Detail Pelatihan Komputer Desa');
        $response->assertSee($this->user->name);
        $response->assertSee('Jenis Belanja');
        $response->assertSee('Tahap Awal');
        $response->assertSee('Pelaksanaan');
        $response->assertSee('Tahap Akhir');
        $this->assertSame(0, substr_count($response->getContent(), 'min-w-0 rounded-xl border border-slate-200 bg-slate-50/60 overflow-hidden'));
        $response->assertSee('Belum ditetapkan');
        $response->assertSee('Seluruh Jenis Belanja yang terdaftar pada sistem sudah dialokasikan ke kegiatan ini.');
        $response->assertDontSee('href="' . route('kegiatan.jenis-belanja.index', $kegiatan) . '"', false);
        $response->assertDontSee('href="' . route('checklist.index', $kegiatan) . '"', false);
        $this->assertSame(1, substr_count($response->getContent(), 'action="' . route('foto.store', $kegiatan) . '"'));
        $this->assertSame(1, substr_count($response->getContent(), 'name="file_foto"'));
        $response->assertSee('Ambil Foto');
        $response->assertSee('Pilih Foto');
        $response->assertSee('alt="Preview foto dokumentasi"', false);
        $response->assertSee("setAttribute('capture', 'environment')", false);
        $this->assertStringNotContainsString('name="file_foto" multiple', $response->getContent());
    }

    public function test_activity_name_is_not_used_as_a_documentation_stage_option(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Pembelian Bahan Material Pembangunan Jalan Dusun Karanggondang',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Pembelian Bahan Material ' . $kegiatan->nama_kegiatan,
        ]);
        FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => 'salah-tahap.jpg',
            'storage_path' => 'foto-dokumentasi/salah-tahap.jpg',
            'progress_percentage' => 0,
        ]);

        $response = $this->actingAs($this->user)->get(route('kegiatan.show', $kegiatan));
        $response->assertOk();
        $response->assertSee('<option value="Tahap Awal">Tahap Awal</option>', false);
        $response->assertSee('<option value="Pelaksanaan">Pelaksanaan</option>', false);
        $response->assertSee('<option value="Tahap Akhir">Tahap Akhir</option>', false);
        $namaTahapBermasalah = 'Pembelian Bahan Material ' . $kegiatan->nama_kegiatan;
        $response->assertDontSee('<option value="' . $namaTahapBermasalah . '">' . $namaTahapBermasalah . '</option>', false);
        $response->assertDontSee('>' . $namaTahapBermasalah . '</h4>', false);
    }

    public function test_authenticated_user_can_view_kegiatan_edit(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Pengadaan Laptop Perangkat Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$kegiatan->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.edit');
        $response->assertSee('Pengadaan Laptop Perangkat Desa');
    }

    public function test_authenticated_user_can_update_kegiatan(): void
    {
        $bidang1 = Bidang::first();
        $bidang2 = Bidang::skip(1)->first();

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Sebelum Perubahan Nama',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put("/kegiatan/{$kegiatan->id}", [
            'nama_kegiatan' => 'Setelah Perubahan Nama',
            'bidang_id' => $bidang2->id,
            'tahun' => 2026,
            'anggaran_awal' => 12000000,
            'anggaran' => 12000000,
            'tanggal_mulai' => '2026-01-05',
            'tanggal_selesai' => '2026-01-20',
            'status_kegiatan' => 'Berlangsung',
            'deskripsi' => 'Deskripsi baru setelah update',
        ]);

        $response->assertRedirect(route('kegiatan.show', $kegiatan));

        $this->assertDatabaseHas('kegiatans', [
            'id' => $kegiatan->id,
            'nama_kegiatan' => 'Setelah Perubahan Nama',
            'bidang_id' => $bidang2->id,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
    }

    public function test_anggaran_awal_dan_anggaran_dapat_diisi_dan_diedit_secara_terpisah(): void
    {
        $bidang = Bidang::first();
        $payload = [
            'nama_kegiatan' => 'Kegiatan Uji Anggaran',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-15',
            'status_kegiatan' => 'Direncanakan',
            'anggaran_awal' => 10000000,
        ];

        $this->actingAs($this->user)->post('/kegiatan', $payload)->assertSessionHasNoErrors();

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Kegiatan Uji Anggaran')->firstOrFail();
        $this->assertSame(10000000, $kegiatan->anggaran_awal);
        $this->assertNull($kegiatan->anggaran);

        $payloadDenganAnggaranTetap = array_merge($payload, [
            'nama_kegiatan' => 'Kegiatan Dengan Anggaran Tetap',
            'anggaran' => 9000000,
        ]);
        $this->post('/kegiatan', $payloadDenganAnggaranTetap)->assertSessionHasNoErrors();
        $kegiatanDenganAnggaranTetap = Kegiatan::where('nama_kegiatan', 'Kegiatan Dengan Anggaran Tetap')->firstOrFail();
        $this->assertSame(10000000, $kegiatanDenganAnggaranTetap->anggaran_awal);
        $this->assertSame(9000000, $kegiatanDenganAnggaranTetap->anggaran);

        $this->put("/kegiatan/{$kegiatan->id}", array_merge($payload, [
            'anggaran_awal' => 11000000,
            'anggaran' => 13000000,
        ]))->assertSessionHasNoErrors();
        $kegiatan->refresh();
        $this->assertSame(11000000, $kegiatan->anggaran_awal);
        $this->assertSame(13000000, $kegiatan->anggaran);

        $payload['nama_kegiatan'] = 'Kegiatan Anggaran Awal Saja';
        $this->post('/kegiatan', $payload)->assertSessionHasNoErrors();
        $kegiatanTanpaAnggaranTetap = Kegiatan::where('nama_kegiatan', 'Kegiatan Anggaran Awal Saja')->firstOrFail();
        $this->assertNull($kegiatanTanpaAnggaranTetap->anggaran);

        $this->put("/kegiatan/{$kegiatanTanpaAnggaranTetap->id}", array_merge($payload, [
            'anggaran' => 5000000,
        ]))->assertSessionHasNoErrors();
        $kegiatanTanpaAnggaranTetap->refresh();
        $this->assertSame(10000000, $kegiatanTanpaAnggaranTetap->anggaran_awal);
        $this->assertSame(5000000, $kegiatanTanpaAnggaranTetap->anggaran);

        $this->put("/kegiatan/{$kegiatanTanpaAnggaranTetap->id}", array_merge($payload, [
            'anggaran' => '',
        ]))->assertSessionHasNoErrors();
        $this->assertNull($kegiatanTanpaAnggaranTetap->fresh()->anggaran);
    }

    public function test_authenticated_user_can_delete_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Yang Dihapus',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$kegiatan->id}");

        $response->assertRedirect(route('kegiatan.index'));
        $this->assertDatabaseMissing('kegiatans', ['id' => $kegiatan->id]);
    }

    // 3. created_by Security Protection
    public function test_created_by_automatically_set_to_authenticated_user(): void
    {
        $bidang = Bidang::first();

        $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Uji Created By',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $this->assertDatabaseHas('kegiatans', [
            'nama_kegiatan' => 'Kegiatan Uji Created By',
            'created_by' => $this->user->id,
        ]);
    }

    public function test_created_by_cannot_be_overridden_via_request(): void
    {
        $bidang = Bidang::first();

        $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Override Attempt',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'Direncanakan',
            'created_by' => 99999,
        ]);

        $this->assertDatabaseHas('kegiatans', [
            'nama_kegiatan' => 'Kegiatan Override Attempt',
            'created_by' => $this->user->id,
        ]);
    }

    // 4. Validation
    public function test_store_kegiatan_requires_nama_kegiatan(): void
    {
        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => '',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $response->assertSessionHasErrors('nama_kegiatan');
    }

    public function test_store_kegiatan_requires_valid_bidang_id(): void
    {
        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Validasi Bidang',
            'bidang_id' => 99999,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $response->assertSessionHasErrors('bidang_id');
    }

    public function test_store_kegiatan_requires_valid_tahun(): void
    {
        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Validasi Tahun',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 1900,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $response->assertSessionHasErrors('tahun');
    }

    public function test_store_kegiatan_requires_valid_status(): void
    {
        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Status Invalid',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-05',
            'status_kegiatan' => 'StatusPalsu',
        ]);

        $response->assertSessionHasErrors('status_kegiatan');
    }

    public function test_store_kegiatan_requires_tanggal_selesai_after_or_equal_tanggal_mulai(): void
    {
        $response = $this->actingAs($this->user)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Tanggal Salah',
            'bidang_id' => Bidang::first()->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'tanggal_mulai' => '2026-02-10',
            'tanggal_selesai' => '2026-02-01',
            'status_kegiatan' => 'Direncanakan',
        ]);

        $response->assertSessionHasErrors('tanggal_selesai');
    }

    // 5. Filtering
    public function test_filter_kegiatan_by_tahun(): void
    {
        $bidang = Bidang::first();
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Tahun 2025',
            'tahun' => 2025,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Tahun 2026',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?tahun=2025');

        $response->assertStatus(200);
        $response->assertSee('Kegiatan Tahun 2025');
        $response->assertDontSee('Kegiatan Tahun 2026');
    }

    public function test_filter_kegiatan_by_bidang(): void
    {
        $bidang1 = Bidang::first();
        $bidang2 = Bidang::skip(1)->first();

        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Kegiatan Bidang 1',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
        Kegiatan::create([
            'bidang_id' => $bidang2->id,
            'nama_kegiatan' => 'Kegiatan Bidang 2',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan?bidang_id={$bidang1->id}");

        $response->assertStatus(200);
        $response->assertSee('Kegiatan Bidang 1');
        $response->assertDontSee('Kegiatan Bidang 2');
    }

    public function test_filter_kegiatan_by_status_kegiatan(): void
    {
        $bidang = Bidang::first();
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Status Direncanakan',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Status Selesai',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=Direncanakan');

        $response->assertStatus(200);
        $response->assertSee('Kegiatan Status Direncanakan');
        $response->assertDontSee('Kegiatan Status Selesai');
    }

    public function test_filter_kegiatan_by_is_archived(): void
    {
        $bidang = Bidang::first();
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Aktif Normal',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);
        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Sudah Diarsipkan',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => true,
            'created_by' => $this->user->id,
        ]);

        $responseActive = $this->actingAs($this->user)->get('/kegiatan?archive=active');
        $responseActive->assertSee('Kegiatan Aktif Normal');
        $responseActive->assertDontSee('Kegiatan Sudah Diarsipkan');

        $responseArchived = $this->actingAs($this->user)->get('/kegiatan?archive=archived');
        $responseArchived->assertSee('Kegiatan Sudah Diarsipkan');
        $responseArchived->assertDontSee('Kegiatan Aktif Normal');
    }

    public function test_filter_kegiatan_combined(): void
    {
        $bidang1 = Bidang::first();

        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Kegiatan Target Filter Kombinasi',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);
        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Kegiatan Lain Berbeda Status',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan?tahun=2026&bidang_id={$bidang1->id}&status_kegiatan=Berlangsung&archive=active");

        $response->assertStatus(200);
        $response->assertSee('Kegiatan Target Filter Kombinasi');
        $response->assertDontSee('Kegiatan Lain Berbeda Status');
    }

    // 6. Archive Management
    public function test_authenticated_user_can_archive_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Mau Diarsipkan',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->post("/kegiatan/{$kegiatan->id}/archive");

        $response->assertRedirect();
        $this->assertDatabaseHas('kegiatans', [
            'id' => $kegiatan->id,
            'is_archived' => true,
        ]);
    }

    public function test_authenticated_user_can_unarchive_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Mau Diaktifkan',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => true,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->post("/kegiatan/{$kegiatan->id}/archive");

        $response->assertRedirect();
        $this->assertDatabaseHas('kegiatans', [
            'id' => $kegiatan->id,
            'is_archived' => false,
        ]);
    }

    public function test_archive_toggle_does_not_change_status_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Uji Preservasi Status',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->post("/kegiatan/{$kegiatan->id}/archive");

        $this->assertDatabaseHas('kegiatans', [
            'id' => $kegiatan->id,
            'status_kegiatan' => 'Berlangsung',
            'is_archived' => true,
        ]);
    }

    // 7. Security Checks
    public function test_delete_kegiatan_via_get_is_not_allowed(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan GET Delete Test',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$kegiatan->id}/delete");

        $response->assertStatus(404);
        $this->assertDatabaseHas('kegiatans', ['id' => $kegiatan->id]);
    }

    public function test_archive_kegiatan_via_get_is_not_allowed(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan GET Archive Test',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$kegiatan->id}/archive");

        $response->assertStatus(405);
        $this->assertDatabaseHas('kegiatans', ['id' => $kegiatan->id, 'is_archived' => false]);
    }

    // 8. Regression Checks
    public function test_regression_tahap2_model_and_db(): void
    {
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('users', ['email' => 'perangkat.kalibening@gmail.com']);
    }
}
