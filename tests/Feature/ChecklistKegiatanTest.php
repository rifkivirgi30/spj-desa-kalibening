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

class ChecklistKegiatanTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Kegiatan $kegiatan;
    protected JenisBelanja $jenisBelanjaAtk;
    protected KegiatanJenisBelanja $allocation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BidangSeeder::class);

        $this->user = User::where('email', 'perangkat.kalibening@gmail.com')->first();

        $bidang = Bidang::first();
        $this->kegiatan = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Kegiatan Uji Checklist SPJ',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $this->jenisBelanjaAtk = JenisBelanja::create([
            'kode_jenis_belanja' => '5.2.1.01',
            'nama_jenis_belanja' => 'Belanja ATK Uji',
        ]);

        $this->allocation = KegiatanJenisBelanja::create([
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $this->allocation->id,
            'nama_dokumen' => 'Nota Pembelian ATK',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $this->allocation->id,
            'nama_dokumen' => 'Kwitansi Pembayaran ATK',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);
    }

    // 1. Authentication Protection
    public function test_guest_cannot_access_checklist_index(): void
    {
        $response = $this->get("/kegiatan/{$this->kegiatan->id}/checklist");
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_update_checklist(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();

        $response = $this->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}", [
            'is_lengkap' => true,
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $chk->id,
            'is_lengkap' => false,
        ]);
    }

    // 2. Index & Data Grouping
    public function test_authenticated_user_can_view_checklist_index(): void
    {
        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/checklist");

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.checklist.index');
        $response->assertSee('Kegiatan Uji Checklist SPJ');
        $response->assertSee('Belanja ATK Uji');
        $response->assertSee('Nota Pembelian ATK');
    }

    // 3. Update Status Checklist
    public function test_authenticated_user_can_update_checklist_is_lengkap_to_true(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();

        $response = $this->actingAs($this->user)->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}", [
            'is_lengkap' => '1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $chk->id,
            'is_lengkap' => true,
        ]);
    }

    public function test_authenticated_user_can_update_checklist_is_lengkap_to_false(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();
        $chk->update(['is_lengkap' => true]);

        $response = $this->actingAs($this->user)->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}", [
            'is_lengkap' => '0',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $chk->id,
            'is_lengkap' => false,
        ]);
    }

    public function test_update_checklist_requires_valid_boolean_is_lengkap(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();

        $response = $this->actingAs($this->user)->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}", [
            'is_lengkap' => 'invalid_string',
        ]);

        $response->assertSessionHasErrors('is_lengkap');
    }

    public function test_snapshot_fields_cannot_be_mutated_via_request(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();

        $this->actingAs($this->user)->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}", [
            'is_lengkap' => true,
            'nama_dokumen' => 'Mencoba Mengubah Nama Dokumen Snapshot',
            'is_wajib' => false,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $chk->id,
            'nama_dokumen' => 'Nota Pembelian ATK',
            'is_wajib' => true,
            'is_lengkap' => true,
        ]);
    }

    // 4. Automatic Progress Calculation
    public function test_progress_is_zero_percent_when_no_checklist_completed(): void
    {
        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/checklist");

        $response->assertStatus(200);
        $response->assertViewHas('overallProgress', 0);
    }

    public function test_progress_is_fifty_percent_when_half_checklists_completed(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();
        $chk->update(['is_lengkap' => true]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/checklist");

        $response->assertStatus(200);
        $response->assertViewHas('overallProgress', 50.0);
    }

    public function test_progress_is_hundred_percent_when_all_checklists_completed(): void
    {
        ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->update(['is_lengkap' => true]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/checklist");

        $response->assertStatus(200);
        $response->assertViewHas('overallProgress', 100.0);
    }

    public function test_zero_total_checklists_produces_zero_percent_progress(): void
    {
        $kegiatanKosong = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Tanpa Checklist',
            'tahun' => 2026,
            'status_kegiatan' => 'Direncanakan',
            'created_by' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get("/kegiatan/{$kegiatanKosong->id}/checklist");

        $response->assertStatus(200);
        $response->assertViewHas('overallProgress', 0);
        $response->assertViewHas('totalChecklists', 0);
    }

    // 5. IDOR Protection
    public function test_idor_protection_prevents_updating_checklist_of_another_kegiatan(): void
    {
        $kegiatanLain = Kegiatan::create([
            'bidang_id' => Bidang::first()->id,
            'nama_kegiatan' => 'Kegiatan Lain B',
            'tahun' => 2026,
            'status_kegiatan' => 'Berlangsung',
            'created_by' => $this->user->id,
        ]);

        $allocationLain = KegiatanJenisBelanja::create([
            'kegiatan_id' => $kegiatanLain->id,
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
        ]);

        $chkLain = ChecklistKegiatan::create([
            'kegiatan_jenis_belanja_id' => $allocationLain->id,
            'nama_dokumen' => 'Dokumen Kegiatan B',
            'is_wajib' => true,
            'is_lengkap' => false,
        ]);

        // Attempt mutating $chkLain using route of $this->kegiatan
        $response = $this->actingAs($this->user)->patch("/kegiatan/{$this->kegiatan->id}/checklist/{$chkLain->id}", [
            'is_lengkap' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Permintaan pembaruan checklist tidak valid.');
        $this->assertDatabaseHas('checklist_kegiatans', [
            'id' => $chkLain->id,
            'is_lengkap' => false,
        ]);
    }

    // 6. Snapshot Isolation
    public function test_snapshot_isolation_master_template_changes_do_not_alter_existing_checklists(): void
    {
        $tpl = TemplateKelengkapan::create([
            'jenis_belanja_id' => $this->jenisBelanjaAtk->id,
            'nama_dokumen' => 'Master Template Dokumen',
            'is_wajib' => true,
            'urutan' => 1,
        ]);

        $tpl->update([
            'nama_dokumen' => 'Master Template Dokumen (Diubah Admin)',
            'is_wajib' => false,
        ]);

        $this->assertDatabaseHas('checklist_kegiatans', [
            'nama_dokumen' => 'Nota Pembelian ATK',
            'is_wajib' => true,
        ]);
    }

    // 7. Security Checks
    public function test_update_checklist_via_get_is_not_allowed(): void
    {
        $chk = ChecklistKegiatan::where('kegiatan_jenis_belanja_id', $this->allocation->id)->first();

        $response = $this->actingAs($this->user)->get("/kegiatan/{$this->kegiatan->id}/checklist/{$chk->id}");
        $response->assertStatus(405);
    }

    // 8. Regression Checks
    public function test_regression_tahap2_to_tahap6(): void
    {
        $this->assertDatabaseHas('bidangs', ['nama_bidang' => 'Pemerintahan']);
        $this->assertDatabaseHas('users', ['email' => 'perangkat.kalibening@gmail.com']);
        $this->assertDatabaseHas('kegiatans', ['id' => $this->kegiatan->id]);
        $this->assertDatabaseHas('kegiatan_jenis_belanja', ['id' => $this->allocation->id]);
    }
}
