<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // 1. Guest ditolak mengakses /kegiatan
    public function test_guest_cannot_access_kegiatan_index(): void
    {
        $response = $this->get('/kegiatan');
        $response->assertRedirect('/login');
    }

    // 2. Authenticated user dapat mengakses /kegiatan
    public function test_authenticated_user_can_access_kegiatan_index(): void
    {
        $response = $this->actingAs($this->user)->get('/kegiatan');
        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.index');
    }

    // 3. Search berdasarkan nama_kegiatan
    public function test_search_by_nama_kegiatan(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembangunan']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Drainase Desa',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pelatihan Posyandu Lansia',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?search=Drainase');
        $response->assertStatus(200);
        $response->assertSee('Pembangunan Drainase Desa');
        $response->assertDontSee('Pelatihan Posyandu Lansia');
    }

    // 4. Search berdasarkan deskripsi
    public function test_search_by_deskripsi(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Alpha',
            'deskripsi' => 'Perbaikan jalan gorong-gorong RT 02',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Beta',
            'deskripsi' => 'Pengadaan jaringan seluler',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?search=gorong-gorong');
        $response->assertStatus(200);
        $response->assertSee('Kegiatan Alpha');
        $response->assertDontSee('Kegiatan Beta');
    }

    // 5. Search berdasarkan nama_bidang
    public function test_search_by_nama_bidang(): void
    {
        $bidangA = Bidang::create(['nama_bidang' => 'Bidang Pertanian Khusus']);
        $bidangB = Bidang::create(['nama_bidang' => 'Bidang Pendidikan Umum']);

        Kegiatan::create([
            'bidang_id' => $bidangA->id,
            'nama_kegiatan' => 'Pengadaan Pupuk Organic',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidangB->id,
            'nama_kegiatan' => 'Bimbingan Belajar',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?search=Pertanian');
        $response->assertStatus(200);
        $response->assertSee('Pengadaan Pupuk Organic');
        $response->assertDontSee('Bimbingan Belajar');
    }

    // 6. Search kosong menampilkan seluruh data
    public function test_empty_search_returns_all_data(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan 1',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan 2',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?search=');
        $response->assertStatus(200);
        $response->assertSee('Kegiatan 1');
        $response->assertSee('Kegiatan 2');
    }

    // 7. Search tanpa hasil menampilkan empty state
    public function test_search_without_matching_results_shows_empty_state(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Sosial']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Bantuan Beras',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?search=KATA_KUNCI_TIDAK_ADA_XYZ');
        $response->assertStatus(200);
        $response->assertSee('Tidak ada kegiatan yang sesuai dengan pencarian atau filter.');
    }

    // 8. Search dengan karakter khusus ditangani dengan aman
    public function test_search_with_special_characters_is_handled_safely(): void
    {
        $response = $this->actingAs($this->user)->get('/kegiatan?search=' . urlencode('<script>alert("xss")</script>%\'"'));
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
    }

    // 9. Filter status Direncanakan, Berlangsung, Selesai
    public function test_filter_by_status_kegiatan(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Infrastruktur']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Target Direncanakan',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Target Selesai',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $responseDirencanakan = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=Direncanakan');
        $responseDirencanakan->assertSee('Target Direncanakan');
        $responseDirencanakan->assertDontSee('Target Selesai');

        $responseSelesai = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=Selesai');
        $responseSelesai->assertSee('Target Selesai');
        $responseSelesai->assertDontSee('Target Direncanakan');
    }

    // 10. Filter bidang_id
    public function test_filter_by_bidang_id(): void
    {
        $bidangA = Bidang::create(['nama_bidang' => 'Bidang A']);
        $bidangB = Bidang::create(['nama_bidang' => 'Bidang B']);

        Kegiatan::create([
            'bidang_id' => $bidangA->id,
            'nama_kegiatan' => 'Kegiatan milik Bidang A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidangB->id,
            'nama_kegiatan' => 'Kegiatan milik Bidang B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan?bidang_id={$bidangA->id}");
        $response->assertStatus(200);
        $response->assertSee('Kegiatan milik Bidang A');
        $response->assertDontSee('Kegiatan milik Bidang B');
    }

    // 11. Filter jenis_belanja_id
    public function test_filter_by_jenis_belanja_id(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Keuangan']);
        $jb1 = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Barang']);
        $jb2 = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Modal']);

        $kegiatan1 = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembelian Alat Tulis',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan1->id,
            'jenis_belanja_id' => $jb1->id,
        ]);

        $kegiatan2 = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembelian Kendaraan Dinas',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatan2->id,
            'jenis_belanja_id' => $jb2->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan?jenis_belanja_id={$jb1->id}");
        $response->assertStatus(200);
        $response->assertSee('Pembelian Alat Tulis');
        $response->assertDontSee('Pembelian Kendaraan Dinas');
    }

    // 12. Filter tanggal mulai min, max, dan range
    public function test_filter_by_tanggal_mulai_range(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Pembangunan']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Januari',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-01-10',
            'tanggal_selesai' => '2026-01-20',
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Juni',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-06-15',
            'tanggal_selesai' => '2026-06-25',
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $responseMin = $this->actingAs($this->user)->get('/kegiatan?tanggal_mulai_min=2026-05-01');
        $responseMin->assertSee('Kegiatan Juni');
        $responseMin->assertDontSee('Kegiatan Januari');

        $responseMax = $this->actingAs($this->user)->get('/kegiatan?tanggal_mulai_max=2026-03-01');
        $responseMax->assertSee('Kegiatan Januari');
        $responseMax->assertDontSee('Kegiatan Juni');

        $responseRange = $this->actingAs($this->user)->get('/kegiatan?tanggal_mulai_min=2026-01-01&tanggal_mulai_max=2026-02-01');
        $responseRange->assertSee('Kegiatan Januari');
        $responseRange->assertDontSee('Kegiatan Juni');
    }

    // 13. Tanggal invalid dan min > max ditangani dengan aman
    public function test_invalid_date_format_and_min_greater_than_max_handled_safely(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Normal Date',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-04-10',
            'tanggal_selesai' => '2026-04-20',
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $responseInvalid = $this->actingAs($this->user)->get('/kegiatan?tanggal_mulai_min=INVALID_DATE_STRING');
        $responseInvalid->assertStatus(200);
        $responseInvalid->assertSee('Kegiatan Normal Date');

        $responseReversed = $this->actingAs($this->user)->get('/kegiatan?tanggal_mulai_min=2026-12-31&tanggal_mulai_max=2026-01-01');
        $responseReversed->assertStatus(200);
    }

    // 14. Filter status SPJ (0_percent, belum_lengkap, lengkap_100)
    public function test_filter_by_spj_status(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang SPJ']);
        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Jasa']);

        // 1. Kegiatan 0% / Tanpa checklist lengkap
        $kegiatan0 = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan SPJ 0 Percent',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        // 2. Kegiatan Belum Lengkap (50%)
        $kegiatanIncomplete = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan SPJ Belum Lengkap',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $allocInc = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanIncomplete->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocInc->id,
            'nama_dokumen' => 'Dokumen 1',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);
        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocInc->id,
            'nama_dokumen' => 'Dokumen 2',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        // 3. Kegiatan Lengkap (100%)
        $kegiatanComplete = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan SPJ Lengkap 100',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $allocComp = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanComplete->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocComp->id,
            'nama_dokumen' => 'Dokumen Lunas',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);

        // Assert 0_percent
        $response0 = $this->actingAs($this->user)->get('/kegiatan?spj_status=0_percent');
        $response0->assertSee('Kegiatan SPJ 0 Percent');
        $response0->assertDontSee('Kegiatan SPJ Lengkap 100');

        // Assert belum_lengkap
        $responseInc = $this->actingAs($this->user)->get('/kegiatan?spj_status=belum_lengkap');
        $responseInc->assertSee('Kegiatan SPJ Belum Lengkap');
        $responseInc->assertDontSee('Kegiatan SPJ Lengkap 100');

        // Assert lengkap_100
        $responseComp = $this->actingAs($this->user)->get('/kegiatan?spj_status=lengkap_100');
        $responseComp->assertSee('Kegiatan SPJ Lengkap 100');
        $responseComp->assertDontSee('Kegiatan SPJ Belum Lengkap');
    }

    // 15. Combined Filter
    public function test_combined_search_status_bidang_and_jenis_belanja(): void
    {
        $bidang1 = Bidang::create(['nama_bidang' => 'Bidang Utama']);
        $bidang2 = Bidang::create(['nama_bidang' => 'Bidang Sampingan']);
        $jb = JenisBelanja::create(['nama_jenis_belanja' => 'Belanja Peralatan']);

        $kegiatanTarget = Kegiatan::create([
            'bidang_id' => $bidang1->id,
            'nama_kegiatan' => 'Pembangunan Balai Pertemuan Utama',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanTarget->id,
            'jenis_belanja_id' => $jb->id,
        ]);

        $kegiatanLain = Kegiatan::create([
            'bidang_id' => $bidang2->id,
            'nama_kegiatan' => 'Pembangunan Taman Bunga',
            'tahun' => 2026,
            'status_kegiatan' => 'Selesai',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan?search=Balai&status_kegiatan=Berlangsung&bidang_id={$bidang1->id}&jenis_belanja_id={$jb->id}");

        $response->assertStatus(200);
        $response->assertSee('Pembangunan Balai Pertemuan Utama');
        $response->assertDontSee('Pembangunan Taman Bunga');
    }

    // 16. Input Filter Invalid ditangani dengan aman
    public function test_invalid_input_parameters_are_handled_safely(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Umum']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Valid',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=INVALID_STATUS&bidang_id=999999&jenis_belanja_id=999999&spj_status=INVALID_SPJ&sort=HACK_SORT');
        $response->assertStatus(200);
        $response->assertSee('Kegiatan Valid');
    }

    // 17. Sorting (terbaru, terlama)
    public function test_sorting_kegiatan(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Sorting']);

        $kegiatanA = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Pertama A',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
            'created_at' => now()->subDays(5),
        ]);

        $kegiatanB = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Kedua B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
            'created_at' => now(),
        ]);

        $responseTerbaru = $this->actingAs($this->user)->get('/kegiatan?sort=terbaru');
        $responseTerbaru->assertStatus(200);

        $responseTerlama = $this->actingAs($this->user)->get('/kegiatan?sort=terlama');
        $responseTerlama->assertStatus(200);
    }

    // 18. Pagination & Preservasi Query String
    public function test_pagination_splits_results_and_retains_query_string_parameters(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Massal']);

        // Buat 15 kegiatan
        for ($i = 1; $i <= 15; $i++) {
            Kegiatan::create([
                'bidang_id' => $bidang->id,
                'nama_kegiatan' => "Kegiatan Massal Ke {$i}",
                'tahun' => 2026,
                'status_kegiatan' => 'Berlangsung',
                'created_by' => $this->user->id,
            ]);
        }

        $responsePage1 = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=Berlangsung&page=1');
        $responsePage1->assertStatus(200);
        $responsePage1->assertSee('status_kegiatan=Berlangsung');

        $responsePage2 = $this->actingAs($this->user)->get('/kegiatan?status_kegiatan=Berlangsung&page=2');
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('status_kegiatan=Berlangsung');
    }

    // 19. Backward compatibility parameter existing
    public function test_existing_tahun_and_archive_filters_remain_functional(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Arsip']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Aktif 2025',
            'tahun' => 2025,
            'status_kegiatan' => 'Selesai',
            'is_archived' => false,
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Arsip 2025',
            'tahun' => 2025,
            'status_kegiatan' => 'Selesai',
            'is_archived' => true,
            'created_by' => $this->user->id,
        ]);

        $responseActive = $this->actingAs($this->user)->get('/kegiatan?tahun=2025&archive=active');
        $responseActive->assertSee('Kegiatan Aktif 2025');
        $responseActive->assertDontSee('Kegiatan Arsip 2025');

        $responseArchived = $this->actingAs($this->user)->get('/kegiatan?tahun=2025&archive=archived');
        $responseArchived->assertSee('Kegiatan Arsip 2025');
        $responseArchived->assertDontSee('Kegiatan Aktif 2025');
    }

    public function test_filter_anggaran_uses_anggaran_tetap_and_not_anggaran_awal(): void
    {
        $bidang = Bidang::create(['nama_bidang' => 'Bidang Anggaran']);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Anggaran Sudah Direvisi',
            'tahun' => 2026,
            'anggaran_awal' => 10000000,
            'anggaran' => 12000000,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Tanpa Anggaran Tetap',
            'tahun' => 2026,
            'anggaran_awal' => 0,
            'anggaran' => null,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->get('/kegiatan?min_anggaran=12000000&max_anggaran=12000000')
            ->assertSee('Anggaran Sudah Direvisi');

        $this->get('/kegiatan?min_anggaran=10000000&max_anggaran=10000000')
            ->assertDontSee('Anggaran Sudah Direvisi');

        $this->get('/kegiatan?min_anggaran=0&max_anggaran=0')
            ->assertDontSee('Tanpa Anggaran Tetap');
    }
}
