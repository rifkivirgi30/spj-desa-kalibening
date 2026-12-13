<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\TahapKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StageDateRulesTest extends TestCase
{
    use RefreshDatabase;

    private function activity(): Kegiatan
    {
        $bidang = Bidang::firstOrCreate(['nama_bidang' => 'Pelaksanaan Pembangunan']);
        $activity = Kegiatan::create([
            'bidang_id' => $bidang->id,
            'nama_kegiatan' => 'Pembangunan Uji Tanggal',
            'tahun' => 2026,
            'tanggal_mulai' => '2026-11-01',
            'tanggal_selesai' => '2026-11-27',
            'pagu_anggaran' => 1000000,
        ]);
        TahapKegiatan::create([
            'kegiatan_id' => $activity->id,
            'nomor_tahapan' => 1,
            'tanggal' => '2026-11-03',
        ]);

        return $activity;
    }

    public function test_new_stage_must_be_inside_activity_dates_and_strictly_after_previous_stage(): void
    {
        $activity = $this->activity();
        $user = User::factory()->create(['role' => 'perangkat_desa']);

        foreach (['2026-10-31', '2026-11-03', '2026-11-02', '2026-11-28'] as $invalidDate) {
            $this->actingAs($user)
                ->post(route('tahapan-spj.stage.store', $activity), ['tanggal' => $invalidDate])
                ->assertSessionHasErrors('tanggal');
        }

        $this->actingAs($user)
            ->post(route('tahapan-spj.stage.store', $activity), ['tanggal' => '2026-11-27'])
            ->assertSessionHas('status');

        $newStage = $activity->tahapKegiatans()->where('nomor_tahapan', 2)->firstOrFail();
        $this->assertSame('2026-11-27', $newStage->tanggal->toDateString());
    }

    public function test_activity_date_range_cannot_be_changed_to_exclude_existing_stage_dates(): void
    {
        $activity = $this->activity();
        $user = User::factory()->create(['role' => 'perangkat_desa']);
        $payload = [
            'nama_kegiatan' => $activity->nama_kegiatan,
            'bidang_id' => $activity->bidang_id,
            'tahun' => $activity->tahun,
            'tanggal_mulai' => '2026-11-04',
            'tanggal_selesai' => '2026-11-20',
            'pagu_anggaran' => $activity->pagu_anggaran,
            'deskripsi' => null,
        ];

        $this->actingAs($user)
            ->put(route('kegiatan.update', $activity), $payload)
            ->assertSessionHasErrors('tanggal_mulai');

        $this->assertSame('2026-11-01', $activity->fresh()->tanggal_mulai->toDateString());
    }

    public function test_stage_date_cannot_be_changed_outside_activity_range(): void
    {
        $activity = $this->activity();
        $stage = $activity->tahapKegiatans()->firstOrFail();
        $user = User::factory()->create(['role' => 'perangkat_desa']);

        foreach (['2026-10-31', '2026-11-28'] as $invalidDate) {
            $this->actingAs($user)
                ->put(route('tahapan-spj.stage.update', [$activity, $stage]), [
                    'tanggal' => $invalidDate,
                    'progres_fisik' => null,
                ])
                ->assertSessionHasErrors('tanggal');
        }
    }

    public function test_updating_a_stage_cannot_make_it_equal_to_a_later_stage(): void
    {
        $activity = $this->activity();
        $firstStage = $activity->tahapKegiatans()->firstOrFail();
        TahapKegiatan::create([
            'kegiatan_id' => $activity->id,
            'nomor_tahapan' => 2,
            'tanggal' => '2026-11-10',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->put(route('tahapan-spj.stage.update', [$activity, $firstStage]), [
                'tanggal' => '2026-11-10',
                'progres_fisik' => null,
            ])
            ->assertSessionHasErrors('tanggal');
    }

    public function test_archived_activity_does_not_accept_new_stages(): void
    {
        $activity = $this->activity();
        $activity->update(['status_arsip' => true]);

        $this->actingAs(User::factory()->create(['role' => 'perangkat_desa']))
            ->post(route('tahapan-spj.stage.store', $activity), ['tanggal' => '2026-11-10'])
            ->assertStatus(409);
    }
}
