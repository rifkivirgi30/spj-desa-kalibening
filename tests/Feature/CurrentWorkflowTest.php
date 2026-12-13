<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\DokumenUmum;
use App\Models\FotoTahapKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\DokumenJenisBelanja;
use App\Models\TahapKegiatan;
use App\Models\User;
use Database\Seeders\JenisBelanjaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CurrentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function createActivity(string $field = 'Pelaksanaan Pembangunan', int $budget = 1000000): Kegiatan
    {
        $bidang = Bidang::firstOrCreate(['nama_bidang' => $field]);

        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Uji',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'pagu_anggaran' => $budget,
        ]);
        TahapKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'nomor_tahapan' => 1,
            'tanggal' => '2026-01-01',
        ]);

        return $kegiatan;
    }

    private function validPdf(string $name = 'spj.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<<>>endobj\n%%EOF");
    }

    public function test_current_schema_uses_singular_workflow_tables_and_has_no_retired_checklist_tables(): void
    {
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('user'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('bidang'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('kegiatan'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('tahapan_kegiatan'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('dokumen_jenis_belanja'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumn('kegiatan', 'pagu_anggaran'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('kegiatan', 'anggaran_awal'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasColumn('tahapan_kegiatan', 'progres_fisik'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('tahapan_kegiatan', 'progress_percentage'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('dokumen_umum'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('dokumen_umum', 'jenis_belanja_id'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('dokumen_umum', 'kategori_dokumen'));
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('foto_kegiatan'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable('checklist_kegiatan'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable('riwayat_verifikasi_spj'));
    }

    public function test_creating_activity_creates_first_stage_and_only_perangkat_can_manage_activities(): void
    {
        $payload = [
            'bidang_id' => Bidang::firstOrCreate(['nama_bidang' => 'Pembinaan Kemasyarakatan'])->id,
            'nama_kegiatan' => 'Pelatihan Warga',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-02-01',
            'tanggal_selesai' => '2026-02-10',
            'pagu_anggaran' => 500000,
            'deskripsi' => 'Keterangan singkat',
        ];

        $this->actingAs(User::factory()->create(['role' => 'sekretaris_desa']))
            ->post(route('kegiatan.store'), $payload)->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->post(route('kegiatan.store'), $payload)->assertRedirect();

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Pelatihan Warga')->firstOrFail();
        $this->assertSame('2026-02-01', $kegiatan->tahapKegiatans()->firstOrFail()->tanggal->toDateString());
    }

    public function test_spj_pdf_upload_waits_for_secretary_and_correction_requires_a_note(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        $perangkat = User::factory()->create(['role' => 'perangkat_desa']);
        $sekdes = User::factory()->create(['role' => 'sekretaris_desa']);

        $this->actingAs($perangkat)->post(route('tahapan-spj.pdf.store', [$kegiatan, $tahap]), [
            'file_pdf' => $this->validPdf(),
        ])->assertSessionHas('status');

        $document = DokumenUmum::where('tahapan_kegiatan_id', $tahap->id)->firstOrFail();
        $this->assertSame('menunggu_verifikasi', $document->status_validasi);
        $this->assertSame(Storage::disk('local')->size($document->lokasi_penyimpanan), $document->ukuran_file);
        Storage::disk('local')->assertExists($document->lokasi_penyimpanan);

        $verifyUrl = route('tahapan-spj.verify', [$kegiatan, $tahap, $document]);
        $statusField = 'status_validasi_dokumen_'.$document->id;
        $noteField = 'catatan_validasi_dokumen_'.$document->id;
        $this->actingAs($sekdes)->post($verifyUrl, [$statusField => 'perlu_perbaikan'])
            ->assertSessionHasErrorsIn('verifikasi_dokumen_'.$document->id, $noteField);
        $this->post($verifyUrl, [
            $statusField => 'perlu_perbaikan',
            $noteField => 'Mohon perbaiki halaman tanda tangan.',
        ])->assertSessionHas('status');
        $this->assertDatabaseHas('dokumen_umum', [
            'dokumen_umum_id' => $document->dokumen_umum_id,
            'status_validasi' => 'perlu_perbaikan',
            'catatan_validasi' => 'Mohon perbaiki halaman tanda tangan.',
        ]);

        $this->actingAs($perangkat)->post(route('tahapan-spj.pdf.store', [$kegiatan, $tahap]), [
            'file_pdf' => $this->validPdf('perbaikan.pdf'),
        ])->assertSessionHas('status');
        $this->assertDatabaseHas('dokumen_umum', [
            'dokumen_umum_id' => $document->dokumen_umum_id,
            'status_validasi' => 'menunggu_verifikasi',
            'catatan_validasi' => 'Mohon perbaiki halaman tanda tangan.',
            'divalidasi_pada' => null,
        ]);
    }

    public function test_secretary_only_sees_stages_with_all_required_pdfs_uploaded(): void
    {
        app(JenisBelanjaSeeder::class)->run();
        $kegiatan = $this->createActivity('Pelaksanaan Pembangunan');
        $stageOne = $kegiatan->tahapKegiatans()->firstOrFail();
        $stageTwo = TahapKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'nomor_tahapan' => 2,
            'tanggal' => '2026-02-01',
        ]);

        $generalPath = 'spj-tahapan/'.$kegiatan->id.'/'.$stageOne->id.'/umum.pdf';
        Storage::disk('local')->put($generalPath, "%PDF-1.4\n%%EOF");
        DokumenUmum::create([
            'tahapan_kegiatan_id' => $stageOne->id,
            'nama_file' => 'umum.pdf',
            'lokasi_penyimpanan' => $generalPath,
            'ukuran_file' => Storage::disk('local')->size($generalPath),
            'status_validasi' => 'menunggu_verifikasi',
        ]);

        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        $allocation = DokumenJenisBelanja::create([
            'tahapan_kegiatan_id' => $stageTwo->id,
            'jenis_belanja_id' => $jenis->id,
            'nominal_realisasi' => 500,
        ]);
        $partialPath = 'spj-tahapan/'.$kegiatan->id.'/'.$stageTwo->id.'/umum.pdf';
        Storage::disk('local')->put($partialPath, "%PDF-1.4\n%%EOF");
        DokumenUmum::create([
            'tahapan_kegiatan_id' => $stageTwo->id,
            'nama_file' => 'umum.pdf',
            'lokasi_penyimpanan' => $partialPath,
            'ukuran_file' => Storage::disk('local')->size($partialPath),
            'status_validasi' => 'menunggu_verifikasi',
        ]);

        $sekdes = User::factory()->create(['role' => 'sekretaris_desa']);
        $this->actingAs($sekdes)->get(route('sekdes.review.index'))
            ->assertOk()
            ->assertSee($kegiatan->nama_kegiatan);

        $this->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()
            ->assertSee('Tahap 1')
            ->assertDontSee('Tahap 2')
            ->assertDontSee('Dokumentasi Kegiatan Tahap 1');

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()
            ->assertSee('Belum Lengkap')
            ->assertSee('Dokumentasi Kegiatan Tahap 1');

        $expensePath = 'spj-tahapan/'.$kegiatan->id.'/'.$stageTwo->id.'/jenis-belanja.pdf';
        Storage::disk('local')->put($expensePath, "%PDF-1.4\n%%EOF");
        $allocation->update([
            'nama_file' => 'jenis-belanja.pdf',
            'lokasi_penyimpanan' => $expensePath,
            'ukuran_file' => Storage::disk('local')->size($expensePath),
        ]);

        $this->actingAs($sekdes)->get(route('sekdes.review.index'))
            ->assertOk()
            ->assertSee($kegiatan->nama_kegiatan);
        $this->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()
            ->assertSee('Tahap 1')
            ->assertSee('Tahap 2');
    }

    public function test_spending_bundle_requires_positive_amounts_and_cannot_exceed_activity_budget(): void
    {
        app(JenisBelanjaSeeder::class)->run();
        $kegiatan = $this->createActivity(budget: 1000);
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        $leaf = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        $user = User::factory()->create(['role' => 'perangkat_desa']);
        $url = route('tahapan-spj.allocation.store', [$kegiatan, $tahap]);

        $this->actingAs($user)->post($url, [
            'jenis_belanja_ids' => [$leaf->id],
            'nominal_realisasis' => [0],
            'jenis_belanja_files' => [$leaf->id => $this->validPdf('jenis-belanja.pdf')],
        ])->assertSessionHasErrors('nominal_realisasis.0');

        $this->post($url, [
            'jenis_belanja_ids' => [$leaf->id],
            'nominal_realisasis' => [1001],
            'jenis_belanja_files' => [$leaf->id => $this->validPdf('jenis-belanja.pdf')],
        ])->assertSessionHasErrors('nominal_realisasis');
        $this->assertDatabaseCount('dokumen_jenis_belanja', 0);
        $this->assertDatabaseCount('dokumen_umum', 0);
    }

    public function test_kades_can_open_only_a_ready_pdf_and_cannot_mutate_spj(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        $tahap->update(['status_persetujuan_kades' => 'menunggu_persetujuan']);
        $path = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/approved.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\n%%EOF");
        $document = DokumenUmum::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'nama_file' => 'approved.pdf',
            'lokasi_penyimpanan' => $path,
            'ukuran_file' => Storage::disk('local')->size($path),
            'status_validasi' => 'lolos_verifikasi',
            'divalidasi_pada' => now(),
        ]);

        $kades = User::factory()->create(['role' => 'kepala_desa']);
        $this->actingAs($kades)->get(route('tahapan-spj.pdf.view', [$kegiatan, $tahap, $document]))->assertOk();
        $this->post(route('tahapan-spj.pdf.store', [$kegiatan, $tahap]), [
            'file_pdf' => $this->validPdf(),
        ])->assertForbidden();
    }

    public function test_kades_receives_a_clear_page_when_combined_pdf_exceeds_fifty_megabytes(): void
    {
        $kegiatan = $this->createActivity('Pelaksanaan Pembangunan');
        $stages = collect([$kegiatan->tahapKegiatans()->firstOrFail()]);

        foreach ([2, 3] as $stageNumber) {
            $stages->push(TahapKegiatan::create([
                'kegiatan_id' => $kegiatan->id,
                'nomor_tahapan' => $stageNumber,
                'tanggal' => '2026-01-0'.$stageNumber,
                'status_persetujuan_kades' => 'menunggu_persetujuan',
            ]));
        }

        foreach ($stages as $stage) {
            $stage->update(['status_persetujuan_kades' => 'menunggu_persetujuan']);
            DokumenUmum::create([
                'tahapan_kegiatan_id' => $stage->id,
                'nama_file' => 'dokumen-umum-'.$stage->nomor_tahapan.'.pdf',
                'lokasi_penyimpanan' => 'uji/dokumen-'.$stage->nomor_tahapan.'.pdf',
                'ukuran_file' => 18 * 1024 * 1024,
                'status_validasi' => 'lolos_verifikasi',
            ]);
            FotoTahapKegiatan::create([
                'tahapan_kegiatan_id' => $stage->id,
                'nama_file' => 'foto-'.$stage->nomor_tahapan.'.jpg',
                'lokasi_penyimpanan' => 'uji/foto-'.$stage->nomor_tahapan.'.jpg',
                'ukuran_file' => 1024,
            ]);
        }

        $this->actingAs(User::factory()->create(['role' => 'kepala_desa']))
            ->get(route('kades.paket.pdf.view', $kegiatan))
            ->assertStatus(413)
            ->assertViewIs('kades.pdf-error')
            ->assertSee('total ukuran PDF dan foto')
            ->assertSee('Batas PDF Gabungan adalah 50 MB dan 200 halaman.')
            ->assertSee('Kembali ke paket tahap');
    }

    public function test_photo_correction_after_kades_return_goes_back_to_kades_without_rechecking_approved_pdfs(): void
    {
        app(JenisBelanjaSeeder::class)->run();
        $kegiatan = $this->createActivity('Pelaksanaan Pembangunan');
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        $allocation = DokumenJenisBelanja::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'jenis_belanja_id' => $jenis->id,
            'nominal_realisasi' => 500,
        ]);

        $generalPath = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/umum.pdf';
        Storage::disk('local')->put($generalPath, "%PDF-1.4\n%%EOF");
        DokumenUmum::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'nama_file' => 'umum.pdf',
            'lokasi_penyimpanan' => $generalPath,
            'ukuran_file' => Storage::disk('local')->size($generalPath),
            'status_validasi' => 'lolos_verifikasi',
            'divalidasi_pada' => now()->subDay(),
        ]);
        $expensePath = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/jenis-belanja.pdf';
        Storage::disk('local')->put($expensePath, "%PDF-1.4\n%%EOF");
        $allocation->update([
            'nama_file' => 'jenis-belanja.pdf',
            'lokasi_penyimpanan' => $expensePath,
            'ukuran_file' => Storage::disk('local')->size($expensePath),
            'status_validasi' => 'lolos_verifikasi',
            'catatan_validasi' => 'Catatan pemeriksaan sebelumnya.',
            'divalidasi_pada' => now()->subDay(),
        ]);

        $photoPath = 'foto-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/foto.jpg';
        Storage::disk('local')->put($photoPath, 'foto-uji');
        FotoTahapKegiatan::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'nama_file' => 'foto.jpg',
            'lokasi_penyimpanan' => $photoPath,
            'ukuran_file' => Storage::disk('local')->size($photoPath),
        ]);
        $tahap->update(['status_persetujuan_kades' => 'menunggu_persetujuan']);

        $kades = User::factory()->create(['role' => 'kepala_desa']);
        $this->actingAs($kades)->post(route('kades.paket.decide', [$kegiatan, $tahap]), [
            'keputusan' => 'perlu_perbaikan',
            'catatan' => 'Foto dokumentasi perlu diganti.',
        ])->assertSessionHas('status');

        $this->assertDatabaseHas('tahapan_kegiatan', [
            'tahapan_kegiatan_id' => $tahap->tahapan_kegiatan_id,
            'status_persetujuan_kades' => 'perlu_perbaikan',
            'catatan_kades' => 'Foto dokumentasi perlu diganti.',
        ]);
        $this->assertSame(1, $tahap->dokumenSpj()->where('status_validasi', 'lolos_verifikasi')->count());
        $this->assertSame(1, $tahap->jenisBelanjas()->where('status_validasi', 'lolos_verifikasi')->count());

        $perangkat = User::factory()->create(['role' => 'perangkat_desa']);
        $this->actingAs($perangkat)->put(route('tahapan-spj.photo.replace', [$kegiatan, $tahap, $tahap->foto()->first()]), [
            'file_foto' => UploadedFile::fake()->image('foto-perbaikan.jpg', 800, 600),
        ])->assertSessionHas('status');

        $this->assertDatabaseHas('tahapan_kegiatan', [
            'tahapan_kegiatan_id' => $tahap->tahapan_kegiatan_id,
            'status_persetujuan_kades' => 'menunggu_persetujuan',
            'catatan_kades' => 'Foto dokumentasi perlu diganti.',
        ]);
        $this->assertSame(1, $tahap->dokumenSpj()->where('status_validasi', 'lolos_verifikasi')->count());
        $this->assertSame(1, $tahap->jenisBelanjas()->where('status_validasi', 'lolos_verifikasi')->count());

        $sekdes = User::factory()->create(['role' => 'sekretaris_desa']);
        $this->actingAs($sekdes)->get(route('sekdes.review.index'))
            ->assertOk()->assertSee($kegiatan->nama_kegiatan);
        $this->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()
            ->assertDontSee(route('tahapan-spj.verify', [$kegiatan, $tahap, $tahap->dokumenSpj->first()]))
            ->assertSee(route('tahapan-spj.verify.cancel', [$kegiatan, $tahap, $tahap->dokumenSpj->first()]));

        $this->actingAs($kades)->post(route('kades.paket.decide', [$kegiatan, $tahap]), [
            'keputusan' => 'disetujui',
        ])->assertSessionHas('status');
        $this->assertDatabaseHas('tahapan_kegiatan', [
            'tahapan_kegiatan_id' => $tahap->tahapan_kegiatan_id,
            'status_persetujuan_kades' => 'disetujui',
            'catatan_kades' => null,
        ]);
        $this->actingAs($sekdes)->get(route('sekdes.review.index'))
            ->assertOk()->assertDontSee($kegiatan->nama_kegiatan);
    }

    public function test_dashboard_counts_spending_only_after_secretary_verification_and_kades_approval(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        app(JenisBelanjaSeeder::class)->run();
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        DokumenJenisBelanja::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'jenis_belanja_id' => $jenis->id,
            'nominal_realisasi' => 500,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))->get(route('dashboard'))
            ->assertOk()->assertViewHas('totalAnggaranRealisasi', 0);

        $path = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/jenis-belanja.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\n%%EOF");
        $generalPath = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/umum.pdf';
        Storage::disk('local')->put($generalPath, "%PDF-1.4\n%%EOF");
        DokumenUmum::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'nama_file' => 'umum.pdf',
            'lokasi_penyimpanan' => $generalPath,
            'ukuran_file' => Storage::disk('local')->size($generalPath),
            'status_validasi' => 'lolos_verifikasi',
            'divalidasi_pada' => now(),
        ]);
        $allocation = $tahap->jenisBelanjas()->firstOrFail();
        $allocation->update([
            'nama_file' => 'jenis-belanja.pdf',
            'lokasi_penyimpanan' => $path,
            'ukuran_file' => Storage::disk('local')->size($path),
            'status_validasi' => 'lolos_verifikasi',
            'divalidasi_pada' => now(),
        ]);

        $tahap->update(['status_persetujuan_kades' => 'disetujui']);
        $this->get(route('dashboard'))->assertOk()->assertViewHas('totalAnggaranRealisasi', 500);
        $allocation->update(['status_validasi' => 'perlu_perbaikan']);
        $this->get(route('dashboard'))->assertOk()->assertViewHas('totalAnggaranRealisasi', 0);
    }

    public function test_activity_and_period_reports_count_spending_only_after_kades_approval(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $tahap = $kegiatan->tahapKegiatans()->firstOrFail();
        app(JenisBelanjaSeeder::class)->run();
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        DokumenJenisBelanja::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'jenis_belanja_id' => $jenis->id,
            'nominal_realisasi' => 700,
        ]);
        $path = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/jenis-belanja.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\n%%EOF");
        $generalPath = 'spj-tahapan/'.$kegiatan->id.'/'.$tahap->id.'/umum.pdf';
        Storage::disk('local')->put($generalPath, "%PDF-1.4\n%%EOF");
        DokumenUmum::create([
            'tahapan_kegiatan_id' => $tahap->id,
            'nama_file' => 'umum.pdf',
            'lokasi_penyimpanan' => $generalPath,
            'ukuran_file' => Storage::disk('local')->size($generalPath),
            'status_validasi' => 'lolos_verifikasi',
            'divalidasi_pada' => now(),
        ]);
        $allocation = $tahap->jenisBelanjas()->firstOrFail();
        $allocation->update([
            'nama_file' => 'jenis-belanja.pdf',
            'lokasi_penyimpanan' => $path,
            'ukuran_file' => Storage::disk('local')->size($path),
            'status_validasi' => 'menunggu_verifikasi',
        ]);
        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']));

        $this->get(route('laporan.kegiatan', ['kegiatan_id' => $kegiatan->id]))
            ->assertOk()->assertViewHas('report', fn (array $report) => $report['total_realization'] === 0);
        $this->assertNull($kegiatan->fresh()->anggaran_realisasi);

        $allocation->update(['status_validasi' => 'lolos_verifikasi']);
        $this->get(route('laporan.kegiatan', ['kegiatan_id' => $kegiatan->id]))
            ->assertOk()->assertViewHas('report', fn (array $report) => $report['total_realization'] === 0);

        $tahap->update(['status_persetujuan_kades' => 'disetujui']);
        $this->get(route('laporan.kegiatan', ['kegiatan_id' => $kegiatan->id]))
            ->assertOk()->assertViewHas('report', fn (array $report) => $report['total_realization'] === 700);
        $this->assertSame(700, $kegiatan->fresh()->anggaran_realisasi);
        $this->get(route('laporan.bulanan', ['bulan' => 1, 'tahun' => 2026]))
            ->assertOk()->assertViewHas('report', fn (array $report) => $report['total_realization'] === 700);
    }
}
