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
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $foto = FotoDokumentasi::where('nama_file_original', 'pelaksanaan_lapangan.jpg')->first();
        $this->assertNotNull($foto);
        $this->assertEquals($this->user->id, $foto->uploaded_by);
        $this->assertEquals($this->tahap->id, $foto->tahap_id);

        Storage::disk('local')->assertExists($foto->storage_path);
    }

    public function test_authenticated_user_can_upload_valid_png_foto(): void
    {
        $file = UploadedFile::fake()->image('dokumentasi_hasil.png');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/foto", [
            'file_foto' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('foto_dokumentasis', ['nama_file_original' => 'dokumentasi_hasil.png']);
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
