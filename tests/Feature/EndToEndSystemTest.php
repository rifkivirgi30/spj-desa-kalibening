<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\Dokumen;
use App\Models\FotoDokumentasi;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TahapDokumentasi;
use App\Models\TemplateKelengkapan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create([
            'email' => 'perangkat@kalibening.desa.id',
            'password' => Hash::make('PasswordDesa123!'),
        ]);
    }

    // WORKFLOW 1 — AUTHENTICATION E2E
    public function test_e2e_workflow_authentication_lifecycle(): void
    {
        // 1. Guest attempt protected route
        $this->get('/dashboard')->assertRedirect('/login');

        // 2. Invalid login attempt
        $responseInvalid = $this->post('/login', [
            'email' => 'perangkat@kalibening.desa.id',
            'password' => 'WrongPassword',
        ]);
        $responseInvalid->assertSessionHasErrors('email');
        $this->assertGuest();

        // 3. Valid login attempt
        $responseLogin = $this->post('/login', [
            'email' => 'perangkat@kalibening.desa.id',
            'password' => 'PasswordDesa123!',
        ]);
        $responseLogin->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->user);

        // 4. Access dashboard as authenticated user
        $this->get('/dashboard')->assertStatus(200)->assertSee('Monitoring SPJ Real-time');

        // 5. Logout
        $responseLogout = $this->post('/logout');
        $responseLogout->assertRedirect('/login');
        $this->assertGuest();

        // 6. Access protected route post-logout
        $this->get('/dashboard')->assertRedirect('/login');
    }

    // WORKFLOW 2 — MASTER DATA E2E (Bidang, Jenis Belanja, Template)
    public function test_e2e_workflow_master_data_crud_lifecycle(): void
    {
        $this->actingAs($this->user);

        // A. Bidang CRUD
        $resStoreBidang = $this->post('/master/bidang', [
            'nama_bidang' => 'Bidang Kesehatan Desa',
            'deskripsi' => 'Pengelolaan posyandu dan kesehatan warga',
        ]);
        $resStoreBidang->assertRedirect('/master/bidang');
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Bidang Kesehatan Desa']);

        $bidang = Bidang::where('nama_bidang', 'Bidang Kesehatan Desa')->first();

        $resUpdateBidang = $this->put("/master/bidang/{$bidang->id}", [
            'nama_bidang' => 'Bidang Kesehatan & Posyandu Desa',
            'deskripsi' => 'Pengelolaan posyandu, pencegahan stunting, dan kesehatan warga',
        ]);
        $resUpdateBidang->assertRedirect('/master/bidang');
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Bidang Kesehatan & Posyandu Desa']);

        // B. Jenis Belanja CRUD
        $resStoreJB = $this->post('/master/jenis-belanja', [
            'nama_jenis_belanja' => 'Belanja Stunting & Medis',
            'deskripsi' => 'Pengadaan makanan tambahan dan obat posyandu',
        ]);
        $resStoreJB->assertRedirect('/master/jenis-belanja');
        $this->assertDatabaseHas('jenis_belanjas', ['nama_jenis_belanja' => 'Belanja Stunting & Medis']);

        $jenisBelanja = JenisBelanja::where('nama_jenis_belanja', 'Belanja Stunting & Medis')->first();

        // C. Template Kelengkapan CRUD
        $resStoreTemplate = $this->post('/master/template-kelengkapan', [
            'jenis_belanja_id' => $jenisBelanja->id,
            'nama_dokumen' => 'Kwitansi Pembelian Makanan Tambahan',
            'is_wajib' => true,
            'urutan' => 1,
        ]);
        $resStoreTemplate->assertRedirect('/master/template-kelengkapan');
        $this->assertDatabaseHas('template_kelengkapans', ['nama_dokumen' => 'Kwitansi Pembelian Makanan Tambahan']);
    }

    // WORKFLOW 3 — KEGIATAN DESA E2E
    public function test_e2e_workflow_kegiatan_desa_lifecycle(): void
    {
        $this->actingAs($this->user);
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Infrastruktur']);

        // 1. Create Kegiatan
        $resStore = $this->post('/kegiatan', [
            'nama_kegiatan' => 'Pembangunan Talud Jalan RT 01',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 10000000,
            'anggaran' => 10000000,
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-15',
            'status_kegiatan' => 'Direncanakan',
            'deskripsi' => 'Pembangunan senderan talud jalan RT 01 RW 02',
        ]);

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Pembangunan Talud Jalan RT 01')->first();
        $this->assertNotNull($kegiatan);
        $resStore->assertRedirect("/kegiatan/{$kegiatan->id}");

        // 2. Show Detail
        $this->get("/kegiatan/{$kegiatan->id}")
            ->assertStatus(200)
            ->assertSee('Pembangunan Talud Jalan RT 01');

        // 3. Edit & Update Kegiatan
        $resUpdate = $this->put("/kegiatan/{$kegiatan->id}", [
            'nama_kegiatan' => 'Pembangunan Talud Jalan RT 01 (Revisi Tahap 1)',
            'bidang_id' => $bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 12000000,
            'anggaran' => 12000000,
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-20',
            'status_kegiatan' => 'Berlangsung',
            'deskripsi' => 'Pembangunan senderan talud jalan RT 01 RW 02 dengan revisi volume',
        ]);
        $resUpdate->assertRedirect("/kegiatan/{$kegiatan->id}");
        $this->assertEquals('Berlangsung', $kegiatan->fresh()->status_kegiatan);

        // 4. Archive & Unarchive
        $this->post("/kegiatan/{$kegiatan->id}/archive");
        $this->assertTrue($kegiatan->fresh()->is_archived);

        $this->post("/kegiatan/{$kegiatan->id}/archive");
        $this->assertFalse($kegiatan->fresh()->is_archived);
    }

    // WORKFLOW 4 — ALOKASI JENIS BELANJA & AUTO-CHECKLIST E2E
    public function test_e2e_workflow_allocation_and_auto_checklist_generation(): void
    {
        $this->actingAs($this->user);
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembangunan']);
        $jenisBelanja = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Bahan Material']);

        // Template Master
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $jenisBelanja->id,
            'nama_dokumen' => 'Nota Semen & Pasir',
            'is_wajib' => true,
            'urutan' => 1,
        ]);
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $jenisBelanja->id,
            'nama_dokumen' => 'Berita Acara Serah Terima Material',
            'is_wajib' => true,
            'urutan' => 2,
        ]);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pemasangan Pavling Block Halaman Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        // Allocate Jenis Belanja
        $resAlloc = $this->post("/kegiatan/{$kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
        $resAlloc->assertSessionHas('status');

        $alloc = KegiatanJenisBelanja::where('kegiatan_id', $kegiatan->id)->first();
        $this->assertNotNull($alloc);

        // Assert Auto-Generated Checklist Snapshots exist
        $this->assertCount(2, $alloc->checklistKegiatans);
        $this->assertDatabaseHas('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $alloc->id,
            'nama_dokumen' => 'Nota Semen & Pasir',
        ]);

        // Duplicate Allocation Prevention Check
        $resDup = $this->post("/kegiatan/{$kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
        $resDup->assertSessionHas('error');
    }

    // WORKFLOW 5 — CHECKLIST SPJ PROGRESS CALCULATION E2E
    public function test_e2e_workflow_checklist_completion_and_progress_recalculation(): void
    {
        $this->actingAs($this->user);
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Ekonomi']);
        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Jasa Konsultan']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Penyusunan RPJM Desa 2026-2032',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $alloc = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $item1 = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc->id,
            'nama_dokumen' => 'Kwitansi Jasa Konsultan',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);
        $item2 = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc->id,
            'nama_dokumen' => 'Laporan Akhir Kajian RPJM',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        // Index checklist page (0% progress)
        $this->get("/kegiatan/{$kegiatan->id}/checklist")
            ->assertStatus(200)
            ->assertSee('0%');

        // Toggle item1 to completed
        $this->patch("/kegiatan/{$kegiatan->id}/checklist/{$item1->id}", ['is_lengkap' => true]);
        $this->assertTrue($item1->fresh()->is_lengkap);

        // Index checklist page (50% progress)
        $this->get("/kegiatan/{$kegiatan->id}/checklist")
            ->assertStatus(200)
            ->assertSee('50%');

        // Toggle item2 to completed
        $this->patch("/kegiatan/{$kegiatan->id}/checklist/{$item2->id}", ['is_lengkap' => true]);
        $this->assertTrue($item2->fresh()->is_lengkap);

        // Index checklist page (100% progress)
        $this->get("/kegiatan/{$kegiatan->id}/checklist")
            ->assertStatus(200)
            ->assertSee('100%');
    }

    // WORKFLOW 6 — DOKUMEN SPJ E2E
    public function test_e2e_workflow_dokumen_spj_upload_view_download_delete(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);

        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);
        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Kantor']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pengadaan Laptop Kantor Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $alloc = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc->id,
            'nama_dokumen' => 'Nota Pembelian Laptop',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        // Upload Dokumen
        $file = UploadedFile::fake()->create('nota_laptop.pdf', 1024, 'application/pdf');
        $resStore = $this->post("/kegiatan/{$kegiatan->id}/checklist/{$checklist->id}/dokumen", [
            'file_dokumen' => $file,
        ]);
        $resStore->assertSessionHas('status');

        $dokumen = Dokumen::where('kegiatan_id', $kegiatan->id)->first();
        $this->assertNotNull($dokumen);
        Storage::disk('local')->assertExists($dokumen->storage_path);

        // Stream View
        $this->get("/kegiatan/{$kegiatan->id}/dokumen/{$dokumen->id}/view")
            ->assertStatus(200);

        // Stream Download
        $this->get("/kegiatan/{$kegiatan->id}/dokumen/{$dokumen->id}/download")
            ->assertStatus(200);

        // Delete Dokumen
        $path = $dokumen->storage_path;
        $this->delete("/kegiatan/{$kegiatan->id}/dokumen/{$dokumen->id}");
        $this->assertDatabaseMissing('dokumens', ['id' => $dokumen->id]);
        Storage::disk('local')->assertMissing($path);
    }

    // WORKFLOW 7 — FOTO DOKUMENTASI E2E
    public function test_e2e_workflow_foto_dokumentasi_upload_gallery_view_delete(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);

        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembangunan']);
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembersihan Saluran Irigasi',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        // Upload Foto
        $photo = UploadedFile::fake()->image('foto_saluran.jpg', 800, 600);
        $resUpload = $this->post("/kegiatan/{$kegiatan->id}/foto", [
            'file_foto' => $photo,
            'nama_tahap' => 'Pembersihan Awal',
            'progress_percentage' => 0,
        ]);
        $resUpload->assertSessionHas('status');

        $foto = FotoDokumentasi::first();
        $this->assertNotNull($foto);
        Storage::disk('local')->assertExists($foto->storage_path);

        // Stream View
        $this->get("/kegiatan/{$kegiatan->id}/foto/{$foto->id}/view")
            ->assertStatus(200);

        // Delete Foto
        $path = $foto->storage_path;
        $this->delete("/kegiatan/{$kegiatan->id}/foto/{$foto->id}");
        $this->assertDatabaseMissing('foto_dokumentasis', ['id' => $foto->id]);
        Storage::disk('local')->assertMissing($path);
    }

    // WORKFLOW 8 — DASHBOARD MONITORING & KPIS E2E
    public function test_e2e_workflow_dashboard_monitoring(): void
    {
        $this->actingAs($this->user);
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Dashboard']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Selesai A',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Berlangsung B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Kegiatan Selesai A');
        $response->assertSee('Kegiatan Berlangsung B');
    }

    // WORKFLOW 9 — SEARCH & ADVANCED FILTERING E2E
    public function test_e2e_workflow_search_and_advanced_filtering(): void
    {
        $this->actingAs($this->user);
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Filter E2E']);
        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Seragam']);

        $kegiatanTarget = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pengadaan Seragam Linmas Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanTarget->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $kegiatanLain = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pelatihan Linmas',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $responseFilter = $this->get("/kegiatan?search=Seragam&status_kegiatan=Berlangsung&bidang_id={$bidang->id}&jenis_belanja_id={$jb->id}&sort=terbaru");

        $responseFilter->assertStatus(200);
        $responseFilter->assertSee('Pengadaan Seragam Linmas Desa');
        $responseFilter->assertDontSee('Pelatihan Linmas');
    }

    // WORKFLOW 10 — UI COMPONENT MARKUP & RESPONSIVENESS ASSERTIONS
    public function test_e2e_ui_component_markup_and_responsive_containers(): void
    {
        $this->actingAs($this->user);

        // Dashboard responsive container
        $resDash = $this->get('/dashboard');
        $resDash->assertStatus(200);
        $resDash->assertSee('grid grid-cols-1', false);

        // Kegiatan index table overflow wrapper
        $resKegiatan = $this->get('/kegiatan');
        $resKegiatan->assertStatus(200);
        $resKegiatan->assertSee('overflow-x-auto', false);
    }
}
