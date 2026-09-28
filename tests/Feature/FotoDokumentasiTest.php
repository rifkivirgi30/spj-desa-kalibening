<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\FotoDokumentasi;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TahapDokumentasi;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoDokumentasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Kegiatan $kegiatan;
    protected TahapDokumentasi $tahap;
    protected ChecklistKegiatan $checklist;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $bidang = Bidang::first();
        $this->kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Uji Foto Dokumentasi',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->tahap = TahapDokumentasi::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Pelaksanaan',
            'tanggal' => now(),
            'keterangan' => 'Tahap Pelaksanaan Lapangan',
        ]);

        // Mock Checklist untuk pengujian integritas snapshot & progress
        $jenisBelanja = JenisBelanja::create([
            'kode_jenis_belanja' => '5.2.1.02',
            'nama_jenis_belanja' => 'Belanja Cetak Banner',
        ]);
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
        $this->checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Kwitansi Banner',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);
    }

    // 1. Authentication Protection
    public function test_guest_cannot_view_foto(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'kegiatan.jpg',
            'storage_path' => 'foto-dokumentasi/test.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}/view");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_download_foto(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'kegiatan.jpg',
            'storage_path' => 'foto-dokumentasi/test.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}/download");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_upload_foto(): void
    {
        $file = UploadedFile::fake()->image('kegiatan.jpg');

        $response = $this->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('foto_dokumentasis', ['nama_file_original' => 'kegiatan.jpg']);
    }

    public function test_guest_cannot_delete_foto(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'kegiatan.jpg',
            'storage_path' => 'foto-dokumentasi/test.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->delete("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}");
        $response->assertRedirect('/login');
        $this->assertDatabaseHas('foto_dokumentasis', ['id' => $foto->id]);
    }

    // 2. Upload Photo & Validations
    public function test_authenticated_user_can_upload_valid_jpg_foto(): void
    {
        $file = UploadedFile::fake()->image('pelaksanaan_lapangan.jpg');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
            'nama_tahap' => 'Pelaksanaan',
            'progress_percentage' => 65,
            'keterangan' => 'Pekerjaan sedang berlangsung',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $foto = FotoDokumentasi::where('nama_file_original', 'pelaksanaan_lapangan.jpg')->first();
        $this->assertNotNull($foto);
        $this->assertEquals($this->user->id, $foto->uploaded_by);
        $this->assertEquals($this->tahap->id, $foto->tahap_id);
        $this->assertEquals(65, $foto->progress_percentage);
        $this->assertEquals('Pekerjaan sedang berlangsung', $foto->keterangan);

        Storage::disk('local')->assertExists($foto->storage_path);
    }

    public function test_authenticated_user_can_upload_valid_png_foto(): void
    {
        $file = UploadedFile::fake()->image('dokumentasi_hasil.png');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
            'progress_percentage' => 100,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('foto_dokumentasis', ['nama_file_original' => 'dokumentasi_hasil.png']);
    }

    public function test_each_upload_request_accepts_only_one_foto_and_can_add_another_in_a_separate_request(): void
    {
        $first = UploadedFile::fake()->image('foto_pertama.jpg');
        $second = UploadedFile::fake()->image('foto_kedua.jpg');

        $this->actingAs($this->user)->post(route('foto.store', $this->kegiatan), [
            'file_foto' => $first,
            'tahap_id' => $this->tahap->id,
            'progress_percentage' => 0,
            'keterangan' => 'Dokumentasi awal kegiatan',
        ])->assertRedirect()->assertSessionHas('status');

        $this->post(route('foto.store', $this->kegiatan), [
            'file_foto' => $second,
            'tahap_id' => $this->tahap->id,
            'progress_percentage' => 25,
            'keterangan' => 'Persiapan kegiatan',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('foto_dokumentasis', [
            'nama_file_original' => 'foto_pertama.jpg',
            'progress_percentage' => 0,
            'keterangan' => 'Dokumentasi awal kegiatan',
        ]);
        $this->assertDatabaseHas('foto_dokumentasis', [
            'nama_file_original' => 'foto_kedua.jpg',
            'progress_percentage' => 25,
            'keterangan' => 'Persiapan kegiatan',
        ]);
    }

    public function test_upload_rejects_an_array_of_multiple_fotos(): void
    {
        $files = [
            UploadedFile::fake()->image('foto_pertama.jpg'),
            UploadedFile::fake()->image('foto_kedua.jpg'),
        ];

        $this->actingAs($this->user)->post(route('foto.store', $this->kegiatan), [
            'file_foto' => $files,
            'tahap_id' => $this->tahap->id,
            'progress_percentage' => 0,
        ])->assertSessionHasErrors('file_foto');

        $this->assertDatabaseCount('foto_dokumentasis', 0);
    }

    public function test_authenticated_user_can_update_foto_progress_and_caption(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'progres.jpg',
            'storage_path' => 'foto-dokumentasi/progres.jpg',
            'uploaded_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->put(route('foto.update', [$this->kegiatan, $foto]), [
            'progress_percentage' => 45,
            'keterangan' => 'Pondasi selesai',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('foto_dokumentasis', [
            'id' => $foto->id,
            'progress_percentage' => 45,
            'keterangan' => 'Pondasi selesai',
        ]);
    }

    public function test_authenticated_user_can_edit_foto_stage_progress_and_caption_without_changing_file(): void
    {
        $tahapBaru = TahapDokumentasi::create([
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Tahap Tambahan',
        ]);
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'dokumentasi.jpg',
            'storage_path' => 'foto-dokumentasi/dokumentasi-aman.jpg',
            'uploaded_by' => $this->user->id,
            'progress_percentage' => 10,
            'keterangan' => 'Keterangan lama',
        ]);

        $this->actingAs($this->user)->put(route('foto.update', [$this->kegiatan, $foto]), [
            'tahap_id' => $tahapBaru->id,
            'progress_percentage' => 75,
            'keterangan' => 'Keterangan baru',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('foto_dokumentasis', [
            'id' => $foto->id,
            'tahap_id' => $tahapBaru->id,
            'progress_percentage' => 75,
            'keterangan' => 'Keterangan baru',
            'nama_file_original' => 'dokumentasi.jpg',
            'storage_path' => 'foto-dokumentasi/dokumentasi-aman.jpg',
        ]);

        $detail = $this->get(route('kegiatan.show', $this->kegiatan));
        $detail->assertSee('>Tahap Tambahan</h4>', false);
        $detail->assertDontSee('>Pelaksanaan</h4>', false);
    }

    public function test_user_cannot_update_foto_from_another_kegiatan(): void
    {
        $otherKegiatan = Kegiatan::create([
            'bidang_id' => $this->kegiatan->bidang_id,
            'nama_kegiatan' => 'Kegiatan Lain',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);
        $otherTahap = TahapDokumentasi::create([
            'kegiatan_id' => $otherKegiatan->id,
            'nama_tahap' => 'Tahap Lain',
        ]);
        $foto = FotoDokumentasi::create([
            'tahap_id' => $otherTahap->id,
            'nama_file_original' => 'private.jpg',
            'storage_path' => 'foto-dokumentasi/private.jpg',
            'uploaded_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->put(route('foto.update', [$this->kegiatan, $foto]), [
            'progress_percentage' => 90,
            'keterangan' => 'Tidak boleh berubah',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('foto_dokumentasis', ['id' => $foto->id, 'progress_percentage' => 0]);
    }

    public function test_user_can_add_documentation_stage(): void
    {
        $this->actingAs($this->user)->post(route('tahap-dokumentasi.store', $this->kegiatan), [
            'nama_tahap' => 'Tahap Tambahan',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('tahap_dokumentasis', [
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => 'Tahap Tambahan',
        ]);
        $this->assertGreaterThanOrEqual(3, $this->kegiatan->tahapDokumentasis()->count());

        $detail = $this->get(route('kegiatan.show', $this->kegiatan));
        $detail->assertSee('<option value="Tahap Tambahan">Tahap Tambahan</option>', false);
        $detail->assertDontSee('>Tahap Tambahan</h4>', false);
    }

    public function test_activity_title_cannot_be_added_as_a_documentation_stage(): void
    {
        $namaTahap = 'Label Tahap ' . $this->kegiatan->nama_kegiatan;

        $this->actingAs($this->user)->post(route('tahap-dokumentasi.store', $this->kegiatan), [
            'nama_tahap' => $namaTahap,
        ])->assertSessionHasErrors('nama_tahap');

        $this->assertDatabaseMissing('tahap_dokumentasis', [
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => $namaTahap,
        ]);
    }

    public function test_upload_cannot_create_a_stage_from_the_activity_title(): void
    {
        $file = UploadedFile::fake()->image('kegiatan.jpg');
        $namaTahap = 'Pembelian Bahan Material ' . $this->kegiatan->nama_kegiatan;

        $this->actingAs($this->user)->post(route('foto.store', $this->kegiatan), [
            'file_foto' => $file,
            'nama_tahap' => $namaTahap,
            'progress_percentage' => 25,
            'keterangan' => 'Uji label tahap',
        ])->assertSessionHasErrors('nama_tahap');

        $this->assertDatabaseMissing('tahap_dokumentasis', [
            'kegiatan_id' => $this->kegiatan->id,
            'nama_tahap' => $namaTahap,
        ]);
        $this->assertDatabaseMissing('foto_dokumentasis', ['nama_file_original' => 'kegiatan.jpg']);
    }

    public function test_detail_shows_only_stages_that_have_uploaded_photos(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'pelaksanaan.jpg',
            'storage_path' => 'foto-dokumentasi/pelaksanaan.jpg',
            'uploaded_by' => null,
            'file_size' => 128000,
            'progress_percentage' => 50,
            'keterangan' => 'Kegiatan berjalan',
        ]);

        $response = $this->actingAs($this->user)->get(route('kegiatan.show', $this->kegiatan));

        $response->assertOk();
        $response->assertSee('Pelaksanaan');
        $response->assertSee('50%');
        $response->assertSee('Kegiatan berjalan');
        $response->assertSee('pelaksanaan.jpg');
        $response->assertSee('Lihat');
        $response->assertSee('Download');
        $response->assertSee('Hapus');
        $response->assertSee('>Edit</summary>', false);
        $response->assertSee('name="tahap_id"', false);
        $response->assertSee('<option value="' . $this->tahap->id . '" selected>', false);
        $response->assertSee('>Pelaksanaan</h4>', false);
        $response->assertDontSee('>Tahap Awal</h4>', false);
        $response->assertDontSee('>Tahap Akhir</h4>', false);
        $this->assertSame(1, substr_count($response->getContent(), 'action="' . route('foto.store', $this->kegiatan) . '"'));
    }

    public function test_each_documentation_photo_has_its_stage_heading_and_uses_three_column_grid(): void
    {
        foreach (range(1, 4) as $number) {
            FotoDokumentasi::create([
                'tahap_id' => $this->tahap->id,
                'nama_file_original' => "foto_{$number}.jpg",
                'storage_path' => "foto-dokumentasi/foto_{$number}.jpg",
                'uploaded_by' => $this->user->id,
                'progress_percentage' => $number * 20,
            ]);
        }

        $response = $this->actingAs($this->user)->get(route('kegiatan.show', $this->kegiatan));

        $response->assertOk();
        $html = $response->getContent();
        $this->assertSame(4, substr_count($html, '<article class="min-w-0 rounded-lg border border-slate-200 bg-white overflow-hidden">'));
        $this->assertSame(4, substr_count($html, '<h4 class="font-extrabold text-white tracking-wide">Pelaksanaan</h4>'));
        $this->assertStringContainsString('grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 items-start', $html);
    }

    public function test_upload_rejects_pdf_files(): void
    {
        $filePdf = UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $filePdf,
        ]);

        $response->assertSessionHasErrors('file_foto');
        $this->assertDatabaseMissing('foto_dokumentasis', ['nama_file_original' => 'dokumen.pdf']);
    }

    public function test_upload_rejects_php_script(): void
    {
        $filePhp = UploadedFile::fake()->create('shell.php', 100, 'text/x-php');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $filePhp,
        ]);

        $response->assertSessionHasErrors('file_foto');
        $this->assertDatabaseMissing('foto_dokumentasis', ['nama_file_original' => 'shell.php']);
    }

    public function test_upload_rejects_exe_executable(): void
    {
        $fileExe = UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $fileExe,
        ]);

        $response->assertSessionHasErrors('file_foto');
        $this->assertDatabaseMissing('foto_dokumentasis', ['nama_file_original' => 'malware.exe']);
    }

    public function test_upload_rejects_files_exceeding_10mb(): void
    {
        // 11 MB file
        $fileLarge = UploadedFile::fake()->create('heavy_photo.jpg', 11264, 'image/jpeg');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $fileLarge,
        ]);

        $response->assertSessionHasErrors('file_foto');
    }

    // 3. Secure Photo Access (View & Download)
    public function test_authenticated_user_can_view_own_kegiatan_foto(): void
    {
        $file = UploadedFile::fake()->image('foto_preview.jpg');
        $path = $file->storeAs('foto-dokumentasi', 'preview_safe.jpg', 'local');

        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'foto_preview.jpg',
            'storage_path' => $path,
            'file_size' => 102400,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}/view");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_authenticated_user_can_download_own_kegiatan_foto(): void
    {
        $file = UploadedFile::fake()->image('foto_download.jpg');
        $path = $file->storeAs('foto-dokumentasi', 'download_safe.jpg', 'local');

        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'foto_download.jpg',
            'storage_path' => $path,
            'file_size' => 102400,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}/download");

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=foto_download.jpg');
    }

    // 4. IDOR Protection
    public function test_idor_protection_prevents_viewing_foto_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Desa B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $tahapLain = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_tahap' => 'Persiapan B',
        ]);

        $fotoLain = FotoDokumentasi::create([
            'tahap_id' => $tahapLain->id,
            'nama_file_original' => 'foto_b.jpg',
            'storage_path' => 'foto-dokumentasi/foto_b.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        // Attempt viewing $fotoLain using route of $this->kegiatan
        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/foto/{$fotoLain->id}/view");
        $response->assertStatus(403);
    }

    public function test_idor_protection_prevents_downloading_foto_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Desa B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $tahapLain = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_tahap' => 'Persiapan B',
        ]);

        $fotoLain = FotoDokumentasi::create([
            'tahap_id' => $tahapLain->id,
            'nama_file_original' => 'foto_b.jpg',
            'storage_path' => 'foto-dokumentasi/foto_b.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/foto/{$fotoLain->id}/download");
        $response->assertStatus(403);
    }

    public function test_idor_protection_prevents_deleting_foto_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Desa B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $tahapLain = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_tahap' => 'Persiapan B',
        ]);

        $fotoLain = FotoDokumentasi::create([
            'tahap_id' => $tahapLain->id,
            'nama_file_original' => 'foto_b.jpg',
            'storage_path' => 'foto-dokumentasi/foto_b.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/foto/{$fotoLain->id}");
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan penghapusan foto tidak valid.');
        $this->assertDatabaseHas('foto_dokumentasis', ['id' => $fotoLain->id]);
    }

    // 5. Delete & Storage Lifecycle
    public function test_authenticated_user_can_delete_foto_and_physical_file_is_deleted(): void
    {
        $file = UploadedFile::fake()->image('foto_hapus.jpg');
        $path = $file->storeAs('foto-dokumentasi', 'hapus_safe.jpg', 'local');

        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'foto_hapus.jpg',
            'storage_path' => $path,
            'file_size' => 102400,
            'uploaded_by' => $this->user->id,
        ]);

        Storage::disk('local')->assertExists($path);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}");

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseMissing('foto_dokumentasis', ['id' => $foto->id]);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_get_request_to_delete_route_returns_405_method_not_allowed(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'dummy.jpg',
            'storage_path' => 'foto-dokumentasi/dummy.jpg',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/foto/{$foto->id}");
        $response->assertStatus(405);
    }

    // 6. Checklist SPJ Isolation & Snapshot Integrity
    public function test_uploading_foto_does_not_change_checklist_is_lengkap(): void
    {
        $file = UploadedFile::fake()->image('foto_pelaksanaan.jpg');

        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
            'progress_percentage' => 0,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $this->checklist->id,
            'is_lengkap' => false,
        ]);
    }

    public function test_uploading_foto_does_not_change_snapshot_nama_dokumen_or_is_wajib(): void
    {
        $file = UploadedFile::fake()->image('foto_pelaksanaan.jpg');

        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
            'progress_percentage' => 0,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $this->checklist->id,
            'nama_dokumen' => 'Kwitansi Banner',
            'is_wajib' => true,
        ]);
    }

    // 7. Relationship Verification (Temuan 1 Fix Verification)
    public function test_foto_has_tahap_dokumentasi_relationship(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'rel_test.jpg',
            'storage_path' => 'foto-dokumentasi/rel_test.jpg',
            'uploaded_by' => $this->user->id,
        ]);

        $this->assertNotNull($foto->tahapDokumentasi);
        $this->assertEquals($this->tahap->id, $foto->tahapDokumentasi->id);
    }

    public function test_tahap_dokumentasi_has_kegiatan_relationship(): void
    {
        $this->assertNotNull($this->tahap->kegiatan);
        $this->assertEquals($this->kegiatan->id, $this->tahap->kegiatan->id);
    }

    public function test_kegiatan_retrieves_correct_foto_dokumentasis_via_relationship(): void
    {
        $foto = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'rel_kegiatan.jpg',
            'storage_path' => 'foto-dokumentasi/rel_kegiatan.jpg',
            'uploaded_by' => $this->user->id,
        ]);

        $kegiatanFresh = $this->kegiatan->fresh();
        $this->assertTrue($kegiatanFresh->fotoDokumentasis->contains($foto->id));
    }

    public function test_foto_of_kegiatan_a_does_not_appear_in_relationship_of_kegiatan_b(): void
    {
        $kegiatanB = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B Isolasi',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $fotoA = FotoDokumentasi::create([
            'tahap_id' => $this->tahap->id,
            'nama_file_original' => 'foto_a.jpg',
            'storage_path' => 'foto-dokumentasi/foto_a.jpg',
            'uploaded_by' => $this->user->id,
        ]);

        $this->assertFalse($kegiatanB->fotoDokumentasis->contains($fotoA->id));
    }

    // 8. Regression Checks
    public function test_regression_tahap2_to_tahap8(): void
    {
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('users', ['email' => 'perangkat.kalibening@gmail.com']);
        $this->assertDatabaseHas('kegiatans', ['id' => $this->kegiatan->id]);
        $this->assertDatabaseHas('tahap_dokumentasis', ['id' => $this->tahap->id]);
    }
}
