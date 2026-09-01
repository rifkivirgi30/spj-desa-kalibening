<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\Dokumen;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumenSpjTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Kegiatan $kegiatan;
    protected JenisBelanja $jenisBelanja;
    protected KegiatanJenisBelanja $allocation;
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
            'nama_kegiatan' => 'Kegiatan Uji Upload SPJ',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->jenisBelanja = JenisBelanja::create([
            'kode_jenis_belanja' => '5.2.1.01',
            'nama_jenis_belanja' => 'Belanja Barang SPJ',
        ]);

        $this->allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanja->id,
        ]);

        $this->checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $this->allocation->id,
            'nama_dokumen' => 'Kwitansi SPJ Uji',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);
    }

    // 1. Authentication Protection
    public function test_guest_cannot_upload_dokumen(): void
    {
        $file = UploadedFile::fake()->create('kwitansi.pdf', 100, 'application/pdf');

        $response = $this->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $file,
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('dokumens', ['nama_file_original' => 'kwitansi.pdf']);
    }

    public function test_guest_cannot_view_dokumen(): void
    {
        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'kwitansi.pdf',
            'storage_path' => 'dokumen-spj/test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}/view");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_download_dokumen(): void
    {
        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'kwitansi.pdf',
            'storage_path' => 'dokumen-spj/test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}/download");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_replace_dokumen(): void
    {
        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'kwitansi.pdf',
            'storage_path' => 'dokumen-spj/test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $fileNew = UploadedFile::fake()->create('kwitansi_baru.pdf', 100, 'application/pdf');
        $response = $this->put("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}", [
            'file_dokumen' => $fileNew,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_delete_dokumen(): void
    {
        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'kwitansi.pdf',
            'storage_path' => 'dokumen-spj/test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->delete("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}");
        $response->assertRedirect('/login');
        $this->assertDatabaseHas('dokumens', ['id' => $dokumen->id]);
    }

    // 2. Upload Document & File Validations
    public function test_authenticated_user_can_upload_pdf_dokumen(): void
    {
        $file = UploadedFile::fake()->create('nota_dinas.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $dokumen = Dokumen::where('checklist_kegiatan_id', $this->checklist->id)->first();
        $this->assertNotNull($dokumen);
        $this->assertEquals('nota_dinas.pdf', $dokumen->nama_file_original);
        $this->assertEquals('application/pdf', $dokumen->mime_type);
        $this->assertEquals($this->user->id, $dokumen->uploaded_by);

        Storage::disk('local')->assertExists($dokumen->storage_path);
    }

    public function test_authenticated_user_can_upload_jpg_and_png_dokumen(): void
    {
        $fileJpg = UploadedFile::fake()->image('foto_nota.jpg');
        $responseJpg = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $fileJpg,
        ]);
        $responseJpg->assertRedirect();
        $this->assertDatabaseHas('dokumens', ['nama_file_original' => 'foto_nota.jpg']);

        $filePng = UploadedFile::fake()->image('bukti_transfer.png');
        $responsePng = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $filePng,
        ]);
        $responsePng->assertRedirect();
        $this->assertDatabaseHas('dokumens', ['nama_file_original' => 'bukti_transfer.png']);
    }

    public function test_upload_rejects_executable_or_invalid_extension(): void
    {
        $filePhp = UploadedFile::fake()->create('script.php', 100, 'text/x-php');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $filePhp,
        ]);

        $response->assertSessionHasErrors('file_dokumen');
        $this->assertDatabaseMissing('dokumens', ['nama_file_original' => 'script.php']);
    }

    public function test_upload_rejects_files_exceeding_max_size(): void
    {
        // 11 MB file exceeds 10 MB limit
        $fileLarge = UploadedFile::fake()->create('large_file.pdf', 11264, 'application/pdf');

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $fileLarge,
        ]);

        $response->assertSessionHasErrors('file_dokumen');
    }

    // 3. Secure Document Access (View & Download)
    public function test_authenticated_user_can_view_dokumen_inline(): void
    {
        $file = UploadedFile::fake()->create('dokumen_preview.pdf', 200, 'application/pdf');
        $path = $file->storeAs('dokumen-spj', 'preview_safe.pdf', 'local');

        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'dokumen_preview.pdf',
            'storage_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 204800,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}/view");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_authenticated_user_can_download_dokumen(): void
    {
        $file = UploadedFile::fake()->create('dokumen_download.pdf', 200, 'application/pdf');
        $path = $file->storeAs('dokumen-spj', 'download_safe.pdf', 'local');

        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'dokumen_download.pdf',
            'storage_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 204800,
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}/download");

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=dokumen_download.pdf');
    }

    // 4. IDOR Protection
    public function test_idor_protection_prevents_viewing_dokumen_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $dokumenLain = Dokumen::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_file_original' => 'rahasia_b.pdf',
            'storage_path' => 'dokumen-spj/rahasia_b.pdf',
            'mime_type' => 'application/pdf',
            'uploaded_by' => $this->user->id,
        ]);

        // Attempt viewing $dokumenLain using route of $this->kegiatan
        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumenLain->id}/view");
        $response->assertStatus(403);
    }

    public function test_idor_protection_prevents_downloading_dokumen_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $dokumenLain = Dokumen::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_file_original' => 'rahasia_b.pdf',
            'storage_path' => 'dokumen-spj/rahasia_b.pdf',
            'mime_type' => 'application/pdf',
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumenLain->id}/download");
        $response->assertStatus(403);
    }

    public function test_idor_protection_prevents_replacing_dokumen_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $dokumenLain = Dokumen::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_file_original' => 'rahasia_b.pdf',
            'storage_path' => 'dokumen-spj/rahasia_b.pdf',
            'mime_type' => 'application/pdf',
            'uploaded_by' => $this->user->id,
        ]);

        $fileNew = UploadedFile::fake()->create('replace_hack.pdf', 100, 'application/pdf');
        $response = $this->actingAs($this->user)->put("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumenLain->id}", [
            'file_dokumen' => $fileNew,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan penggantian dokumen tidak valid.');
        $this->assertDatabaseHas('dokumens', ['id' => $dokumenLain->id, 'nama_file_original' => 'rahasia_b.pdf']);
    }

    public function test_idor_protection_prevents_deleting_dokumen_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $dokumenLain = Dokumen::create([
            'kegiatan_id' => $kegiatanLain->id,
            'nama_file_original' => 'rahasia_b.pdf',
            'storage_path' => 'dokumen-spj/rahasia_b.pdf',
            'mime_type' => 'application/pdf',
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumenLain->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan penghapusan dokumen tidak valid.');
        $this->assertDatabaseHas('dokumens', ['id' => $dokumenLain->id]);
    }

    public function test_idor_protection_prevents_uploading_to_checklist_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $allocationLain = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanLain->id,
            'jenis_belanja_id' => $this->jenisBelanja->id,
        ]);

        $checklistLain = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocationLain->id,
            'nama_dokumen' => 'Checklist B',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $file = UploadedFile::fake()->create('upload_hack.pdf', 100, 'application/pdf');

        // Attempt uploading to $checklistLain using route of $this->kegiatan
        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$checklistLain->id}/dokumen", [
            'file_dokumen' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan upload dokumen tidak valid.');
        $this->assertDatabaseMissing('dokumens', ['nama_file_original' => 'upload_hack.pdf']);
    }

    // 5. Replace Document
    public function test_authenticated_user_can_replace_dokumen_and_old_physical_file_is_deleted(): void
    {
        $oldFile = UploadedFile::fake()->create('lama.pdf', 100, 'application/pdf');
        $oldPath = $oldFile->storeAs('dokumen-spj', 'file_lama.pdf', 'local');

        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'lama.pdf',
            'storage_path' => $oldPath,
            'mime_type' => 'application/pdf',
            'file_size' => 102400,
            'uploaded_by' => $this->user->id,
        ]);

        Storage::disk('local')->assertExists($oldPath);

        $newFile = UploadedFile::fake()->create('baru.pdf', 200, 'application/pdf');
        $response = $this->actingAs($this->user)->put("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}", [
            'file_dokumen' => $newFile,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $dokumenFresh = $dokumen->fresh();
        $this->assertEquals('baru.pdf', $dokumenFresh->nama_file_original);
        $this->assertNotEquals($oldPath, $dokumenFresh->storage_path);

        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($dokumenFresh->storage_path);
    }

    // 6. Delete Document
    public function test_authenticated_user_can_delete_dokumen_and_physical_file_is_deleted(): void
    {
        $file = UploadedFile::fake()->create('hapus_me.pdf', 100, 'application/pdf');
        $path = $file->storeAs('dokumen-spj', 'hapus_safe.pdf', 'local');

        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'hapus_me.pdf',
            'storage_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => 102400,
            'uploaded_by' => $this->user->id,
        ]);

        Storage::disk('local')->assertExists($path);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('dokumens', ['id' => $dokumen->id]);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_delete_dokumen_via_get_is_rejected(): void
    {
        $dokumen = Dokumen::create([
            'kegiatan_id' => $this->kegiatan->id,
            'checklist_kegiatan_id' => $this->checklist->id,
            'nama_file_original' => 'dummy.pdf',
            'storage_path' => 'dokumen-spj/dummy.pdf',
            'mime_type' => 'application/pdf',
            'uploaded_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/dokumen/{$dokumen->id}");
        $response->assertStatus(405);
    }

    // 7. Checklist Integration & Snapshot Isolation
    public function test_uploading_dokumen_does_not_automatically_change_is_lengkap(): void
    {
        $file = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $file,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $this->checklist->id,
            'is_lengkap' => false,
        ]);
    }

    public function test_snapshot_nama_dokumen_and_is_wajib_remain_immutable_during_upload(): void
    {
        $file = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/checklist/{$this->checklist->id}/dokumen", [
            'file_dokumen' => $file,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $this->checklist->id,
            'nama_dokumen' => 'Kwitansi SPJ Uji',
            'is_wajib' => true,
        ]);
    }

    // 8. Regression Checks
    public function test_regression_tahap2_to_tahap7(): void
    {
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('users', ['email' => 'perangkat.kalibening@gmail.com']);
        $this->assertDatabaseHas('kegiatans', ['id' => $this->kegiatan->id]);
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $this->allocation->id]);
        $this->assertDatabaseHas('checklist_kegiatans', ['id' => $this->checklist->id]);
    }
}
