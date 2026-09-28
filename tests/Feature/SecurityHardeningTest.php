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
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;
    private User $userB;
    private Bidang $bidang;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userA = User::factory()->create(['name' => 'User A']);
        $this->userB = User::factory()->create(['name' => 'User B']);
        $this->bidang = Bidang::create(['nama_bidang' => 'Bidang Keuangan & Umum']);
    }

    // 1. Authentication Security: Guest Restrictions
    public function test_guest_redirected_from_all_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kegiatan')->assertRedirect('/login');
        $this->get('/master/bidang')->assertRedirect('/login');
        $this->get('/master/jenis-belanja')->assertRedirect('/login');
        $this->get('/master/template-kelengkapan')->assertRedirect('/login');
    }

    // 2. IDOR Protection: Dokumen SPJ View & Download Cross-Activity Access
    public function test_idor_document_view_and_download_belonging_to_another_activity_is_blocked(): void
    {
        Storage::fake('local');

        $kegiatanA = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userB->id,
        ]);

        $dokumenB = Dokumen::create([
            'kegiatan_id' => $kegiatanB->id,
            'nama_file_original' => 'kwitansi.pdf',
            'storage_path' => 'dokumen-spj/test-uuid.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'uploaded_by' => $this->userB->id,
        ]);

        Storage::disk('local')->put('dokumen-spj/test-uuid.pdf', 'dummy content');

        // Access dokumenB via kegiatanA route (IDOR attempt)
        $responseView = $this->actingAs($this->userA)->get("/kegiatan/{$kegiatanA->id}/dokumen/{$dokumenB->id}/view");
        $responseView->assertStatus(403);

        $responseDownload = $this->actingAs($this->userA)->get("/kegiatan/{$kegiatanA->id}/dokumen/{$dokumenB->id}/download");
        $responseDownload->assertStatus(403);
    }

    // 3. IDOR Protection: Dokumen SPJ Update & Delete Cross-Activity Access
    public function test_idor_document_update_and_delete_belonging_to_another_activity_is_blocked(): void
    {
        Storage::fake('local');

        $kegiatanA = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userB->id,
        ]);

        $dokumenB = Dokumen::create([
            'kegiatan_id' => $kegiatanB->id,
            'nama_file_original' => 'nota.pdf',
            'storage_path' => 'dokumen-spj/test-uuid-2.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 2048,
            'uploaded_by' => $this->userB->id,
        ]);

        $fileNew = UploadedFile::fake()->create('new_document.pdf', 500, 'application/pdf');

        $responseUpdate = $this->actingAs($this->userA)->put("/kegiatan/{$kegiatanA->id}/dokumen/{$dokumenB->id}", [
            'file_dokumen' => $fileNew,
        ]);
        $responseUpdate->assertSessionHas('error');

        $responseDelete = $this->actingAs($this->userA)->delete("/kegiatan/{$kegiatanA->id}/dokumen/{$dokumenB->id}");
        $responseDelete->assertSessionHas('error');
    }

    // 4. IDOR Protection: Foto Dokumentasi View, Download & Delete Cross-Activity Access
    public function test_idor_photo_view_download_and_delete_belonging_to_another_activity_is_blocked(): void
    {
        Storage::fake('local');

        $kegiatanA = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Alpha',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Beta',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userB->id,
        ]);

        $tahapB = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatanB->id,
            'nama_tahap' => 'Tahap Pelaksanaan B',
        ]);

        $fotoB = FotoDokumentasi::create([
            'tahap_id' => $tahapB->id,
            'nama_file_original' => 'foto_lapangan.jpg',
            'storage_path' => 'foto-dokumentasi/foto-uuid-b.jpg',
            'file_size' => 4096,
            'uploaded_by' => $this->userB->id,
        ]);

        Storage::disk('local')->put('foto-dokumentasi/foto-uuid-b.jpg', 'fake image content');

        $responseView = $this->actingAs($this->userA)->get("/kegiatan/{$kegiatanA->id}/foto/{$fotoB->id}/view");
        $responseView->assertStatus(403);

        $responseDownload = $this->actingAs($this->userA)->get("/kegiatan/{$kegiatanA->id}/foto/{$fotoB->id}/download");
        $responseDownload->assertStatus(403);

        $responseDelete = $this->actingAs($this->userA)->delete("/kegiatan/{$kegiatanA->id}/foto/{$fotoB->id}");
        $responseDelete->assertSessionHas('error');
    }

    // 5. IDOR Protection: Checklist Update Cross-Activity Access
    public function test_idor_checklist_update_belonging_to_another_activity_is_blocked(): void
    {
        $kegiatanA = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan X',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Y',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userB->id,
        ]);

        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Modal']);
        $allocB = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanB->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $checklistB = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocB->id,
            'nama_dokumen' => 'Kwitansi Pembelian B',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $response = $this->actingAs($this->userA)->patch("/kegiatan/{$kegiatanA->id}/checklist/{$checklistB->id}", [
            'is_lengkap' => true,
        ]);

        $response->assertSessionHas('error');
        $this->assertFalse($checklistB->fresh()->is_lengkap);
    }

    // 6. IDOR Protection: Allocation Destroy Cross-Activity Access
    public function test_idor_allocation_destroy_belonging_to_another_activity_is_blocked(): void
    {
        $kegiatanA = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Main A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Main B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userB->id,
        ]);

        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Jasa']);
        $allocB = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanB->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $response = $this->actingAs($this->userA)->delete("/kegiatan/{$kegiatanA->id}/jenis-belanja/{$allocB->id}");

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $allocB->id]);
    }

    // 7. Mass Assignment Hardening: created_by Protection
    public function test_created_by_field_cannot_be_overridden_via_request(): void
    {
        $response = $this->actingAs($this->userA)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Uji Mass Assignment',
            'bidang_id' => $this->bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'anggaran' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->userB->id, // Intentionally spoofed
        ]);

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Kegiatan Uji Mass Assignment')->first();
        $this->assertNotNull($kegiatan);
        $this->assertEquals($this->userA->id, $kegiatan->created_by);
    }

    // 8. Input Validation & Parameter Tampering
    public function test_invalid_input_parameters_are_rejected(): void
    {
        // Invalid Status
        $response1 = $this->actingAs($this->userA)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Invalid Status',
            'bidang_id' => $this->bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'anggaran' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'HACKED_STATUS',
        ]);
        $response1->assertSessionHasErrors('status_kegiatan');

        // Invalid Date Order (selesai before mulai)
        $response2 = $this->actingAs($this->userA)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Invalid Date',
            'bidang_id' => $this->bidang->id,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'anggaran' => 1000000,
            'tanggal_mulai' => '2026-05-10',
            'tanggal_selesai' => '2026-05-01',
            'status_kegiatan' => 'Berlangsung',
        ]);
        $response2->assertSessionHasErrors('tanggal_selesai');

        // Invalid Bidang ID
        $response3 = $this->actingAs($this->userA)->post('/kegiatan', [
            'nama_kegiatan' => 'Kegiatan Invalid Bidang',
            'bidang_id' => 999999,
            'tahun' => 2026,
            'anggaran_awal' => 1000000,
            'anggaran' => 1000000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-10',
            'status_kegiatan' => 'Direncanakan',
        ]);
        $response3->assertSessionHasErrors('bidang_id');
    }

    // 9. SQL Injection Security
    public function test_search_and_filter_handles_sql_injection_payloads_safely(): void
    {
        Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Normal',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $payloads = [
            "' OR 1=1 --",
            "1' UNION SELECT 1,2,3--",
            "'; DROP TABLE kegiatans; --",
            "admin'--",
        ];

        foreach ($payloads as $payload) {
            $response = $this->actingAs($this->userA)->get('/kegiatan?search=' . urlencode($payload) . '&status_kegiatan=' . urlencode($payload) . '&sort=' . urlencode($payload));
            $response->assertStatus(200);
        }
    }

    // 10. XSS Output Escaping
    public function test_xss_payloads_are_escaped_in_blade_output(): void
    {
        $xssPayload = '<script>alert("XSS_SECURITY_TEST")</script>';

        $kegiatan = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan XSS ' . $xssPayload,
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $response = $this->actingAs($this->userA)->get('/kegiatan');
        $response->assertStatus(200);
        $response->assertDontSee($xssPayload, false);
    }

    // 11. File Upload Security: Extension & MIME Whitelisting
    public function test_executable_files_and_invalid_mimes_are_rejected(): void
    {
        Storage::fake('local');

        $kegiatan = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Upload Test',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $phpShell = UploadedFile::fake()->create('malicious.php', 100, 'text/x-php');
        $exeFile = UploadedFile::fake()->create('virus.exe', 100, 'application/x-msdownload');

        $responsePhp = $this->actingAs($this->userA)->post("/kegiatan/{$kegiatan->id}/foto", [
            'file_foto' => $phpShell,
        ]);
        $responsePhp->assertSessionHasErrors('file_foto');

        $responseExe = $this->actingAs($this->userA)->post("/kegiatan/{$kegiatan->id}/foto", [
            'file_foto' => $exeFile,
        ]);
        $responseExe->assertSessionHasErrors('file_foto');
    }

    // 12. Private Storage Security: Direct Public Access is Blocked
    public function test_private_storage_files_are_not_publicly_accessible(): void
    {
        $responseDoc = $this->get('/storage/dokumen-spj/secret-doc.pdf');
        $this->assertTrue(in_array($responseDoc->status(), [403, 404], true));

        $responseFoto = $this->get('/storage/foto-dokumentasi/secret-photo.jpg');
        $this->assertTrue(in_array($responseFoto->status(), [403, 404], true));
    }

    // 13. State Mutation via GET is Prevention Check
    public function test_state_mutation_via_get_method_is_prevented(): void
    {
        $kegiatan = Kegiatan::create([
            'bidang_id' => $this->bidang->id,
            'nama_kegiatan' => 'Kegiatan Method Test',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->userA->id,
        ]);

        $responseArchiveGet = $this->actingAs($this->userA)->get("/kegiatan/{$kegiatan->id}/archive");
        $this->assertTrue(in_array($responseArchiveGet->status(), [404, 405], true));
    }

    // 14. Defensive Security Headers Presence
    public function test_security_headers_are_present_in_responses(): void
    {
        $response = $this->actingAs($this->userA)->get('/dashboard');
        $response->assertStatus(200);

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
