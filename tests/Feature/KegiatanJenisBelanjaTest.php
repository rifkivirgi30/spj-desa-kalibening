<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\ChecklistKegiatan;
use App\Models\JenisBelanja;
use App\Models\Kegiatan;
use App\Models\KegiatanJenisBelanja;
use App\Models\TemplateKelengkapan;
use App\Models\User;
use Database\Seeders\BidangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanJenisBelanjaTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Kegiatan $kegiatan;
    protected JenisBelanja $jenisBelanjaAtk;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $bidang = Bidang::first();
        $this->kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Uji Alokasi Belanja',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->jenisBelanjaAtk = JenisBelanja::create([
            'kode_jenis_belanja' => '5.2.1.01',
            'nama_jenis_belanja' => 'Belanja ATK Desa',
        ]);

        TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Nota Pembelian ATK',
            'is_wajib' => true,
            'urutan' => 1,
        ]);

        TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Kwitansi Pembayaran ATK',
            'is_wajib' => true,
            'urutan' => 2,
        ]);

        TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Foto Barang ATK',
            'is_wajib' => false,
            'urutan' => 3,
        ]);
    }

    // 1. Authentication Protection
    public function test_guest_cannot_access_allocation_index(): void
    {
        $response = $this->get("/kegiatan/{$this->kegiatan->id}/jenis-belanja");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_store_allocation(): void
    {
        $response = $this->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);
        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('kegiatan_jenis_belanja', [
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);
    }

    public function test_guest_cannot_destroy_allocation(): void
    {
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response = $this->delete("/kegiatan/{$this->kegiatan->id}/jenis-belanja/{$allocation->id}");
        $response->assertRedirect('/login');
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $allocation->id]);
    }

    // 2. Index & Allocation Display
    public function test_authenticated_user_can_view_allocation_index(): void
    {
        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/jenis-belanja");

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.jenis_belanja.index');
        $response->assertSee('Belanja ATK Desa');
        $response->assertSee('Kegiatan Uji Alokasi Belanja');
    }

    public function test_detail_kegiatan_contains_jenis_belanja_checklist_and_document_management(): void
    {
        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $allocation = KegiatanJenisBelanja::where('kegiatan_id', $this->kegiatan->id)->firstOrFail();
        $checklist = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocation->id)->firstOrFail();

        $jenisBelanjaMakan = JenisBelanja::create([
            'nama_jenis_belanja' => 'Belanja Makan Minum',
        ]);
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $jenisBelanjaMakan->id,
            'nama_dokumen' => 'Daftar Penerima Makan',
            'is_wajib' => true,
            'urutan' => 1,
        ]);
        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $jenisBelanjaMakan->id,
        ]);
        $allocationMakan = KegiatanJenisBelanja::where('kegiatan_id', $this->kegiatan->id)
            ->where('jenis_belanja_id', $jenisBelanjaMakan->id)
            ->firstOrFail();
        $checklistMakan = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocationMakan->id)->firstOrFail();

        $response = $this->actingAs($this->user)->get(route('kegiatan.show', $this->kegiatan));

        $response->assertOk();
        $response->assertSee('Belanja ATK Desa');
        $response->assertSee('Belanja Makan Minum');
        $response->assertSee('Nota Pembelian ATK');
        $response->assertSee('Daftar Penerima Makan');
        $response->assertSee('Dokumen SPJ');
        $response->assertSee('Tandai Lengkap');
        $response->assertSee(route('checklist.update', [$this->kegiatan, $checklist]), false);
        $response->assertSee(route('checklist.update', [$this->kegiatan, $checklistMakan]), false);
        $response->assertSee(route('dokumen.store', [$this->kegiatan, $checklist]), false);
        $response->assertSee(route('kegiatan.jenis-belanja.destroy', [$this->kegiatan, $allocation]), false);
        $response->assertDontSee('href="' . route('kegiatan.jenis-belanja.index', $this->kegiatan) . '"', false);
        $response->assertDontSee('href="' . route('checklist.index', $this->kegiatan) . '"', false);
    }

    public function test_already_allocated_jenis_belanja_not_shown_in_available_dropdown(): void
    {
        KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/jenis-belanja");

        $response->assertStatus(200);
        $response->assertSee('Seluruh Jenis Belanja yang terdaftar pada sistem sudah dialokasikan ke kegiatan ini.');
    }

    // 3. Store Allocation & Auto-Generate Checklist
    public function test_authenticated_user_can_store_allocation_and_auto_generate_checklist(): void
    {
        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $allocation = KegiatanJenisBelanja::where('kegiatan_id', $this->kegiatan->id)
            ->where('jenis_belanja_id', $this->jenisBelanjaAtk->id)
            ->first();

        $this->assertNotNull($allocation);

        $checklists = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocation->id)->get();
        $this->assertCount(3, $checklists);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Nota Pembelian ATK',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Foto Barang ATK',
            'is_wajib' => false,
            'is_lengkap' => false,
        ]);
    }

    // 4. Snapshot Isolation
    public function test_snapshot_isolation_master_template_changes_do_not_alter_existing_snapshots(): void
    {
        // Store allocation for Kegiatan A
        $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $allocation = KegiatanJenisBelanja::where('kegiatan_id', $this->kegiatan->id)->first();
        $checklistsCountBefore = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocation->id)->count();
        $this->assertEquals(3, $checklistsCountBefore);

        // Administrator adds a new master template for Belanja ATK Desa AFTER allocation
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Berita Acara Serah Terima ATK',
            'is_wajib' => true,
            'urutan' => 4,
        ]);

        // Modify existing template
        $templateNota = TemplateKelengkapan::where('nama_dokumen', 'Nota Pembelian ATK')->first();
        $templateNota->update(['nama_dokumen' => 'Nota Pembelian ATK (Updated Master)']);

        // Assert Kegiatan A snapshot count and values DID NOT CHANGE
        $checklistsCountAfter = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocation->id)->count();
        $this->assertEquals(3, $checklistsCountAfter);
        $this->assertDatabaseHas('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Nota Pembelian ATK',
        ]);
        $this->assertDatabaseMissing('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Berita Acara Serah Terima ATK',
        ]);
    }

    public function test_snapshot_isolation_new_allocation_receives_latest_master_templates(): void
    {
        // Add new template first
        TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Template Baru Tambahan',
            'is_wajib' => true,
            'urutan' => 4,
        ]);

        // Create new Kegiatan B
        $kegiatanB = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->post("/kegiatan/{$kegiatanB->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $allocationB = KegiatanJenisBelanja::where('kegiatan_id', $kegiatanB->id)->first();
        $checklistsB = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $allocationB->id)->get();
        $this->assertCount(4, $checklistsB);
        $this->assertDatabaseHas('checklist_kegiatans', [
            'kegiatan_jenis_belanja_id' => $allocationB->id,
            'nama_dokumen' => 'Template Baru Tambahan',
        ]);
    }

    // 5. Duplicate Allocation Protection
    public function test_duplicate_allocation_is_rejected(): void
    {
        KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertEquals(1, KegiatanJenisBelanja::where('kegiatan_id', $this->kegiatan->id)->count());
    }

    public function test_store_allocation_requires_valid_jenis_belanja_id(): void
    {
        $response = $this->actingAs($this->user)->post("/kegiatan/{$this->kegiatan->id}/jenis-belanja", [
            'jenis_belanja_id' => 99999,
        ]);

        $response->assertSessionHasErrors('jenis_belanja_id');
    }

    // 6. Delete & IDOR Protection
    public function test_authenticated_user_can_destroy_allocation(): void
    {
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocation->id,
            'nama_dokumen' => 'Dummy Snapshot Document',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/jenis-belanja/{$allocation->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('kegiatan_jenis_belanja', ['id' => $allocation->id]);
        $this->assertDatabaseMissing('checklist_kegiatans', ['nama_dokumen' => 'Dummy Snapshot Document']);
    }

    public function test_idor_protection_prevents_deleting_allocation_belonging_to_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Lain',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $allocationKegiatanLain = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanLain->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        // Attempt deleting allocation of kegiatanLain using route of $this->kegiatan
        $response = $this->actingAs($this->user)->delete("/kegiatan/{$this->kegiatan->id}/jenis-belanja/{$allocationKegiatanLain->id}");

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan alokasi jenis belanja tidak valid.');
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $allocationKegiatanLain->id]);
    }

    public function test_destroy_allocation_via_get_is_not_allowed(): void
    {
        $allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/jenis-belanja/{$allocation->id}");
        $response->assertStatus(405);
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $allocation->id]);
    }

    // 7. Regression Checks
    public function test_regression_tahap2_to_tahap5(): void
    {
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('users', ['email' => 'perangkat.kalibening@gmail.com']);
        $this->assertDatabaseHas('kegiatans', ['id' => $this->kegiatan->id]);
    }
}
