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
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    // 1. Guest tidak dapat mengakses /dashboard
    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    // 2. Authenticated user dapat mengakses /dashboard
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    // 3. Total kegiatan dihitung benar
    public function test_total_kegiatan_metric_is_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembangunan']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan 1',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan 2',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalKegiatan', 2);
    }

    // 4. Count Direncanakan, Berlangsung, Selesai dihitung benar
    public function test_status_kegiatan_metrics_are_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pemberdayaan']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan A',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan C',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalDirencanakan', 1);
        $response->assertViewHas('totalBerlangsung', 1);
        $response->assertViewHas('totalSelesai', 1);
    }

    // 5. Total anggaran dihitung benar
    public function test_total_anggaran_metric_is_calculated_correctly(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalAnggaran');
    }

    public function test_total_anggaran_uses_anggaran_tetap_and_ignores_anggaran_awal_and_null(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Anggaran Dashboard']);

        foreach ([
            ['Kegiatan Anggaran Tetap A', 10000000, 7000000],
            ['Kegiatan Anggaran Tetap B', 20000000, 5000000],
            ['Kegiatan Tanpa Anggaran Tetap', 30000000, null],
        ] as [$nama, $anggaranAwal, $anggaranTetap]) {
            Kegiatan::create([
                'bidang_id' => $bidang->id,
                'nama_kegiatan' => $nama,
                'tahun' => 2026,
                'anggaran_awal' => $anggaranAwal,
                'anggaran' => $anggaranTetap,
                'status_kegiatan' => 'Berlangsung',
                'created_by' => $user->id,
            ]);
        }

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('totalAnggaran', 12000000);
        $response->assertSee('—');
    }

    // 6. Total dan completed checklist dihitung benar
    public function test_total_and_completed_checklist_metrics_are_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pemerintahan']);
        $jenisBelanja = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Modul']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan SPJ Test',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        $chk1 = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Kwitansi',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);

        $chk2 = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Nota Pembelian',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalGlobalChecklist', 2);
        $response->assertViewHas('completedGlobalChecklist', 1);
        $response->assertViewHas('remainingGlobalChecklist', 1);
        $response->assertViewHas('globalProgressSpj', 50);
    }

    // 7. Zero checklist tidak menyebabkan division by zero
    public function test_zero_checklist_does_not_cause_division_by_zero(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembinaan']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Tanpa Checklist',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalGlobalChecklist', 0);
        $response->assertViewHas('globalProgressSpj', 0);
    }

    // 8. Progress SPJ per kegiatan dihitung benar
    public function test_progress_spj_per_kegiatan_is_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pertanian']);
        $jenisBelanja = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Material']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Irigasi',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Laporan Akhir',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);

        $kegiatans = $response->viewData('kegiatans');
        $this->assertCount(1, $kegiatans);
        $this->assertEquals(100, $kegiatans->first()->progress_spj);
    }

    // 9. Priority monitoring memasukkan kegiatan progress < 100% dan mengabaikan yang 100%
    public function test_priority_monitoring_includes_incomplete_kegiatans_and_excludes_100_percent_completed(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Kesehatan']);
        $jenisBelanja = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Obat']);

        // Kegiatan 1: Incomplete (50%)
        $kegiatanIncomplete = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Posyandu Lansia',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $alloc1 = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanIncomplete->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc1->id,
            'nama_dokumen' => 'Daftar Hadir',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);
        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc1->id,
            'nama_dokumen' => 'Dokumentasi',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        // Kegiatan 2: Complete (100%)
        $kegiatanComplete = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pengadaan Vitamin',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $alloc2 = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanComplete->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $alloc2->id,
            'nama_dokumen' => 'Kwitansi Pembelian',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);

        $priorityKegiatans = $response->viewData('priorityKegiatans');
        $this->assertCount(1, $priorityKegiatans);
        $this->assertEquals('Posyandu Lansia', $priorityKegiatans->first()->nama_kegiatan);
    }

    // 10. Priority monitoring mengurutkan berdasarkan status dan progress
    public function test_priority_monitoring_sorts_by_status_and_progress(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pendidikan']);

        $kegiatanDirencanakan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pelatihan Komputer',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $user->id,
        ]);

        $kegiatanBerlangsung = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Bimbel Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);

        $priorityKegiatans = $response->viewData('priorityKegiatans');
        $this->assertCount(2, $priorityKegiatans);
        $this->assertEquals('Bimbel Desa', $priorityKegiatans->first()->nama_kegiatan);
    }

    // 11. Metric Dokumen dihitung benar
    public function test_document_metrics_are_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Infrastruktur']);
        $jenisBelanja = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Alat']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Perbaikan Jembatan',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        $checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Surat Jalan',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);

        Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'checklist_kegiatan_id' => $checklist->id,
            'nama_file_original' => 'surat_jalan.pdf',
            'storage_path' => 'dokumen-spj/doc1.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 2048576, // 2 MB
            'uploaded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalDokumens', 1);
        $response->assertViewHas('kegiatanWithDokumenCount', 1);
    }

    // 12. Metric Foto Dokumentasi dihitung benar
    public function test_photo_metrics_are_calculated_correctly(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Sosial']);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Bantuan Sembako',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Penyaluran',
        ]);

        FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => 'foto1.jpg',
            'storage_path' => 'foto-dokumentasi/foto1.jpg',
            'file_size' => 102400,
            'uploaded_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalFotos', 1);
        $response->assertViewHas('kegiatanWithFotoCount', 1);
    }

    // 13. Filter status bekerja
    public function test_filter_by_status_returns_only_matching_kegiatans(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Budaya']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pentas Seni A',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pentas Seni B',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard?status=Selesai');
        $response->assertStatus(200);

        $kegiatans = $response->viewData('kegiatans');
        $this->assertCount(1, $kegiatans);
        $this->assertEquals('Pentas Seni B', $kegiatans->first()->nama_kegiatan);
    }

    // 14. Filter bidang bekerja
    public function test_filter_by_bidang_returns_only_matching_kegiatans(): void
    {
        $user = User::factory()->create();
        $bidang1 = Bidang::create(['nama_bidang' => 'Bidang A']);
        $bidang2 = Bidang::create(['nama_bidang' => 'Bidang B']);

        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Kegiatan 1',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang2->id,
            'nama_kegiatan' => 'Kegiatan 2',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard?bidang_id=' . $bidang1->id);
        $response->assertStatus(200);

        $kegiatans = $response->viewData('kegiatans');
        $this->assertCount(1, $kegiatans);
        $this->assertEquals('Kegiatan 1', $kegiatans->first()->nama_kegiatan);
    }

    // 15. Kombinasi filter status + bidang bekerja
    public function test_combined_status_and_bidang_filters(): void
    {
        $user = User::factory()->create();
        $bidang1 = Bidang::create(['nama_bidang' => 'Bidang Alpha']);
        $bidang2 = Bidang::create(['nama_bidang' => 'Bidang Beta']);

        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Target Match',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Mismatch Status',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang2->id,
            'nama_kegiatan' => 'Mismatch Bidang',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard?status=Selesai&bidang_id=' . $bidang1->id);
        $response->assertStatus(200);

        $kegiatans = $response->viewData('kegiatans');
        $this->assertCount(1, $kegiatans);
        $this->assertEquals('Target Match', $kegiatans->first()->nama_kegiatan);
    }

    // 16. Filter invalid ditangani dengan aman
    public function test_invalid_filter_parameters_are_handled_safely(): void
    {
        $user = User::factory()->create();
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Normal',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->get('/dashboard?status=HACK_INJECTION&bidang_id=999999');
        $response->assertStatus(200);

        $kegiatans = $response->viewData('kegiatans');
        $this->assertCount(1, $kegiatans);
    }
}
