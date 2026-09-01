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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseAndModelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    // 1. Database dapat terkoneksi
    public function test_database_can_connect(): void
    {
        $this->assertNotNull(DB::connection()->getPdo());
    }

    // 2. Tabel bidangs tersedia
    public function test_table_bidangs_exists(): void
    {
        $this->assertTrue(Schema::hasTable('bidangs'));
    }

    // 3. Tabel kegiatans tersedia
    public function test_table_kegiatans_exists(): void
    {
        $this->assertTrue(Schema::hasTable('kegiatans'));
    }

    // 4. Tabel jenis_belanjas tersedia
    public function test_table_jenis_belanjas_exists(): void
    {
        $this->assertTrue(Schema::hasTable('jenis_belanjas'));
    }

    // 5. Tabel template_kelengkapans tersedia
    public function test_table_template_kelengkapans_exists(): void
    {
        $this->assertTrue(Schema::hasTable('template_kelengkapans'));
    }

    // 6. Tabel kegiatan_jenis_belanja tersedia
    public function test_table_kegiatan_jenis_belanja_exists(): void
    {
        $this->assertTrue(Schema::hasTable('kegiatan_jenis_belanja'));
    }

    // 7. Tabel checklist_kegiatans tersedia
    public function test_table_checklist_kegiatans_exists(): void
    {
        $this->assertTrue(Schema::hasTable('checklist_kegiatans'));
    }

    // 8. Tabel dokumens tersedia
    public function test_table_dokumens_exists(): void
    {
        $this->assertTrue(Schema::hasTable('dokumens'));
    }

    // 9. Tabel tahap_dokumentasis tersedia
    public function test_table_tahap_dokumentasis_exists(): void
    {
        $this->assertTrue(Schema::hasTable('tahap_dokumentasis'));
    }

    // 10. Tabel foto_dokumentasis tersedia
    public function test_table_foto_dokumentasis_exists(): void
    {
        $this->assertTrue(Schema::hasTable('foto_dokumentasis'));
    }

    // 11. Terdapat tepat 5 bidang hasil seeding
    public function test_has_exact_5_seeded_bidangs(): void
    {
        $this->assertEquals(5, Bidang::count());
    }

    // 12. Bidang dapat memiliki banyak kegiatan
    public function test_bidang_has_many_kegiatans(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Jalan Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);

        $this->assertTrue($bidang->kegiatans->contains($kegiatan));
    }

    // 13. Kegiatan memiliki bidang
    public function test_kegiatan_belongs_to_bidang(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pemberdayaan Posyandu',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
        ]);

        $this->assertEquals($bidang->id, $kegiatan->bidang->id);
    }

    // 14. Kegiatan memiliki user pembuat
    public function test_kegiatan_belongs_to_creator_user(): void
    {
        $user = User::first();
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pengadaan Laptop Kantor',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $user->id,
        ]);

        $this->assertEquals($user->id, $kegiatan->createdBy->id);
        $this->assertTrue($user->kegiatans->contains($kegiatan));
    }

    // 15. Jenis belanja memiliki template
    public function test_jenis_belanja_has_many_templates(): void
    {
        $jenisBelanja = JenisBelanja::where('nama_jenis_belanja', 'Belanja ATK')->first();
        $this->assertGreaterThan(0, $jenisBelanja->templateKelengkapans->count());
    }

    // 16. Kegiatan dapat memiliki jenis belanja
    public function test_kegiatan_can_have_jenis_belanja(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pelatihan Komputer Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();

        $kegiatan->jenisBelanjas()->attach($jenisBelanja->id);

        $this->assertTrue($kegiatan->jenisBelanjas->contains($jenisBelanja));
    }

    // 17. Jenis belanja dapat digunakan pada banyak kegiatan
    public function test_jenis_belanja_can_belong_to_many_kegiatans(): void
    {
        $bidang = Bidang::first();
        $kegiatan1 = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $kegiatan2 = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();

        $jenisBelanja->kegiatans()->attach([$kegiatan1->id, $kegiatan2->id]);

        $this->assertCount(2, $jenisBelanja->kegiatans);
    }

    // 18. KegiatanJenisBelanja memiliki checklist
    public function test_kegiatan_jenis_belanja_has_checklists(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan C',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();

        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        $checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Kuitansi Pembelian',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $this->assertTrue($allocation->checklistKegiatans->contains($checklist));
    }

    // 19. Checklist dapat memiliki dokumen
    public function test_checklist_has_dokumen(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan D',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
        $checklist = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Kuitansi Pembelian',
        ]);

        $dokumen = Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'checklist_kegiatan_id' => $checklist->id,
            'nama_file_original' => 'kuitansi.pdf',
            'storage_path' => 'dokumens/kuitansi.pdf',
        ]);

        $this->assertTrue($checklist->dokumens->contains($dokumen));
        $this->assertEquals($checklist->id, $dokumen->checklistKegiatan->id);
    }

    // 20. Kegiatan dapat memiliki dokumen umum
    public function test_kegiatan_has_general_dokumens(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan E',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);

        $dokumen = Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'checklist_kegiatan_id' => null,
            'nama_file_original' => 'sk_kegiatan.pdf',
            'storage_path' => 'dokumens/sk_kegiatan.pdf',
        ]);

        $this->assertTrue($kegiatan->dokumens->contains($dokumen));
        $this->assertNull($dokumen->checklist_kegiatan_id);
    }

    // 21. Kegiatan memiliki tahap dokumentasi
    public function test_kegiatan_has_tahap_dokumentasis(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan F',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);

        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Tahap Nol Persen (0%)',
        ]);

        $this->assertTrue($kegiatan->tahapDokumentasis->contains($tahap));
    }

    // 22. Tahap dokumentasi memiliki banyak foto
    public function test_tahap_has_many_foto_dokumentasis(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan G',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Tahap Seratus Persen (100%)',
        ]);

        $foto = FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => 'foto1.jpg',
            'storage_path' => 'fotos/foto1.jpg',
        ]);

        $this->assertTrue($tahap->fotoDokumentasis->contains($foto));
        $this->assertEquals($tahap->id, $foto->tahapDokumentasi->id);
    }

    // 23. User dapat tercatat sebagai uploader
    public function test_user_recorded_as_uploader(): void
    {
        $user = User::first();
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan H',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Pelaksanaan',
        ]);

        $dokumen = Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_file_original' => 'laporan.pdf',
            'storage_path' => 'dokumens/laporan.pdf',
            'uploaded_by' => $user->id,
        ]);

        $foto = FotoDokumentasi::create([
            'tahap_id' => $tahap->id,
            'nama_file_original' => 'lap.jpg',
            'storage_path' => 'fotos/lap.jpg',
            'uploaded_by' => $user->id,
        ]);

        $this->assertEquals($user->id, $dokumen->uploadedBy->id);
        $this->assertEquals($user->id, $foto->uploadedBy->id);
    }

    // 24. Duplicate (kegiatan_id, jenis_belanja_id) ditolak database
    public function test_duplicate_kegiatan_jenis_belanja_is_rejected(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan I',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);
    }

    // 25. Penghapusan kegiatan menghapus relasi turunannya sesuai foreign key
    public function test_deleting_kegiatan_cascades_children(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan J',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $tahap = TahapDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_tahap' => 'Persiapan',
        ]);
        $dokumen = Dokumen::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_file_original' => 'doc.pdf',
            'storage_path' => 'dokumens/doc.pdf',
        ]);

        $tahapId = $tahap->id;
        $dokumenId = $dokumen->id;

        $kegiatan->delete();

        $this->assertDatabaseMissing('kegiatans', ['id' => $kegiatan->id]);
        $this->assertDatabaseMissing('tahap_dokumentasis', ['id' => $tahapId]);
        $this->assertDatabaseMissing('dokumens', ['id' => $dokumenId]);
    }

    // 26. Penghapusan jenis belanja yang masih digunakan kegiatan harus ditolak
    public function test_deleting_used_jenis_belanja_is_restricted(): void
    {
        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan K',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);
        $jenisBelanja = JenisBelanja::first();

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        $jenisBelanja->delete();
    }

    // 27. Snapshot checklist tidak bergantung pada perubahan template master
    public function test_checklist_snapshot_isolation(): void
    {
        $jenisBelanja = JenisBelanja::where('nama_jenis_belanja', 'Belanja ATK')->first();
        $templateCountBefore = $jenisBelanja->templateKelengkapans->count();

        $bidang = Bidang::first();
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan L',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
        ]);

        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan->id,
            'jenis_belanja_id' => $jenisBelanja->id,
        ]);

        // Create snapshot from current templates
        foreach ($jenisBelanja->templateKelengkapans as $template) {
            ChecklistKegiatan::create([
                'kegiatan_jenis_belanja_id' => $allocation->id,
                'nama_dokumen' => $template->nama_dokumen,
                'is_wajib' => $template->is_wajib,
                'is_lengkap' => false,
            ]);
        }

        $checklistCountBefore = $allocation->checklistKegiatans()->count();
        $this->assertEquals($templateCountBefore, $checklistCountBefore);

        // Modify template master (add new template)
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $jenisBelanja->id,
            'nama_dokumen' => 'Dokumen Baru Master Template',
            'is_wajib' => true,
        ]);

        // Verify existing checklist remains unchanged
        $this->assertEquals($checklistCountBefore, $allocation->checklistKegiatans()->count());
    }
}
