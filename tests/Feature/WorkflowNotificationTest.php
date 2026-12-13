<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\DokumenJenisBelanja;
use App\Models\DokumenUmum;
use App\Models\FotoTahapKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\TahapKegiatan;
use App\Models\User;
use Database\Seeders\JenisBelanjaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkflowNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        app(JenisBelanjaSeeder::class)->run();
    }

    public function test_notifications_follow_secretary_validation_kades_decision_and_all_stage_archive_readiness(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $stageOne = $kegiatan->tahapKegiatans()->firstOrFail();
        $stageTwo = TahapKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'nomor_tahapan' => 2,
            'tanggal' => '2026-02-01',
        ]);
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        [$generalOne, $expenseOne] = $this->addDocuments($kegiatan, $stageOne, $jenis, 'menunggu_verifikasi');

        $perangkat = User::factory()->create(['role' => 'perangkat_desa']);
        $sekdes = User::factory()->create(['role' => 'sekretaris_desa']);
        $kades = User::factory()->create(['role' => 'kepala_desa']);

        $this->actingAs($sekdes)->get(route('dashboard'))
            ->assertOk()->assertSee('Berkas SPJ menunggu validasi');
        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()->assertDontSee('Validasi Sekdes selesai; tahap diajukan kepada Kades');

        $this->actingAs($sekdes)->post(route('tahapan-spj.verify', [$kegiatan, $stageOne, $generalOne]), [
            'status_validasi_dokumen_'.$generalOne->id => 'lolos_verifikasi',
        ])->assertSessionHas('status');
        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()->assertDontSee('Validasi Sekdes selesai; tahap diajukan kepada Kades');

        $this->actingAs($sekdes)->post(route('tahapan-spj.realisasi.verify', [$kegiatan, $stageOne, $expenseOne]), [
            'status_validasi_realisasi_'.$expenseOne->id => 'lolos_verifikasi',
        ])->assertSessionHas('status');

        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()->assertSee('Validasi Sekdes selesai; tahap diajukan kepada Kades');
        $this->actingAs($kades)->get(route('dashboard'))
            ->assertOk()->assertSee('Paket tahap menunggu keputusan');

        $this->post(route('kades.paket.decide', [$kegiatan, $stageOne]), [
            'keputusan' => 'disetujui',
        ])->assertSessionHas('status');

        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()->assertDontSee('Kegiatan siap diarsipkan');
        $this->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()->assertDontSee('Pindahkan ke Arsip');

        $this->addDocuments($kegiatan, $stageTwo, $jenis, 'lolos_verifikasi');
        $stageTwo->update(['status_persetujuan_kades' => 'disetujui']);

        $this->get(route('dashboard'))
            ->assertOk()->assertSee('Kegiatan siap diarsipkan');
        $this->get(route('tahapan-spj.show', $kegiatan))
            ->assertOk()->assertSee('Pindahkan ke Arsip');
    }

    public function test_construction_activity_cannot_be_notified_or_archived_until_every_stage_has_a_photo(): void
    {
        $kegiatan = $this->createActivity('Pelaksanaan Pembangunan');
        $stage = $kegiatan->tahapKegiatans()->firstOrFail();
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        $this->addDocuments($kegiatan, $stage, $jenis, 'lolos_verifikasi');
        $stage->update(['status_persetujuan_kades' => 'disetujui']);
        $perangkat = User::factory()->create(['role' => 'perangkat_desa']);

        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()->assertDontSee('Kegiatan siap diarsipkan');
        $this->post(route('kegiatan.arsip.archive', $kegiatan))
            ->assertSessionHasErrors('status_arsip');
        $this->assertFalse($kegiatan->fresh()->status_arsip);

        FotoTahapKegiatan::create([
            'tahapan_kegiatan_id' => $stage->id,
            'nama_file' => 'foto.jpg',
            'lokasi_penyimpanan' => 'foto-tahapan/uji/foto.jpg',
            'ukuran_file' => 100,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()->assertSee('Kegiatan siap diarsipkan');
        $this->post(route('kegiatan.arsip.archive', $kegiatan))
            ->assertRedirect(route('kegiatan.arsip.show', $kegiatan));
        $this->assertTrue($kegiatan->fresh()->status_arsip);
    }

    public function test_secretary_repair_request_notifies_the_responsible_perangkat_with_its_note(): void
    {
        $kegiatan = $this->createActivity('Pembinaan Kemasyarakatan');
        $stage = $kegiatan->tahapKegiatans()->firstOrFail();
        $jenis = JenisBelanja::where('kode', '5.2.1.01')->firstOrFail();
        [$general] = $this->addDocuments($kegiatan, $stage, $jenis, 'menunggu_verifikasi');
        $perangkat = User::factory()->create(['role' => 'perangkat_desa']);
        $sekdes = User::factory()->create(['role' => 'sekretaris_desa']);

        $this->actingAs($sekdes)->post(route('tahapan-spj.verify', [$kegiatan, $stage, $general]), [
            'status_validasi_dokumen_'.$general->id => 'perlu_perbaikan',
            'catatan_validasi_dokumen_'.$general->id => 'Mohon lengkapi tanda tangan pada halaman terakhir.',
        ])->assertSessionHas('status');

        $this->actingAs($perangkat)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Perbaikan berkas diminta Sekretaris Desa')
            ->assertSee('Mohon lengkapi tanda tangan pada halaman terakhir.');
    }

    private function createActivity(string $field): Kegiatan
    {
        $bidang = Bidang::firstOrCreate(['nama_bidang' => $field]);
        $kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Uji Notifikasi',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'pagu_anggaran' => 1000000,
        ]);
        TahapKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'nomor_tahapan' => 1,
            'tanggal' => '2026-01-01',
        ]);

        return $kegiatan;
    }

    /** @return array{DokumenUmum, DokumenJenisBelanja} */
    private function addDocuments(Kegiatan $kegiatan, TahapKegiatan $stage, JenisBelanja $jenis, string $status): array
    {
        $general = DokumenUmum::create([
            'tahapan_kegiatan_id' => $stage->id,
            'nama_file' => 'umum-'.$stage->nomor_tahapan.'.pdf',
            'lokasi_penyimpanan' => 'spj/umum-'.$stage->nomor_tahapan.'.pdf',
            'ukuran_file' => 100,
            'status_validasi' => $status,
            'divalidasi_pada' => $status === 'lolos_verifikasi' ? now() : null,
        ]);
        $expense = DokumenJenisBelanja::create([
            'tahapan_kegiatan_id' => $stage->id,
            'jenis_belanja_id' => $jenis->id,
            'nominal_realisasi' => 100000,
            'nama_file' => 'belanja-'.$stage->nomor_tahapan.'.pdf',
            'lokasi_penyimpanan' => 'spj/belanja-'.$stage->nomor_tahapan.'.pdf',
            'ukuran_file' => 100,
            'status_validasi' => $status,
            'divalidasi_pada' => $status === 'lolos_verifikasi' ? now() : null,
        ]);

        return [$general, $expense];
    }
}
