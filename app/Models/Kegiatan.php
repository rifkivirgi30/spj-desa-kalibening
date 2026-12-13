<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\HasEntityPrimaryKey;

class Kegiatan extends Model
{
    use HasFactory;
    use HasEntityPrimaryKey;

    protected $table = 'kegiatan';

    protected $primaryKey = 'kegiatan_id';

    public $timestamps = false;

    protected $fillable = [
        'bidang_id',
        'nama_kegiatan',
        'tahun',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'pagu_anggaran',
        'status_arsip',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'pagu_anggaran' => 'integer',
        'status_arsip' => 'boolean',
    ];

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function tahapKegiatans(): HasMany
    {
        return $this->hasMany(TahapKegiatan::class, 'kegiatan_id')->orderBy('nomor_tahapan');
    }

    public function getAnggaranRealisasiAttribute(): ?int
    {
        $this->loadMissing('tahapKegiatans.jenisBelanjas', 'tahapKegiatans.dokumenSpj');
        $total = $this->tahapKegiatans->sum(fn (TahapKegiatan $stage) => $stage->nominalRealisasiDisetujui());

        return $total > 0 ? (int) $total : null;
    }

    public function archiveEligibilityIssue(): ?string
    {
        $this->loadMissing([
            'bidang',
            'tahapKegiatans.dokumenSpj',
            'tahapKegiatans.jenisBelanjas',
            'tahapKegiatans.foto',
        ]);

        if ($this->tahapKegiatans->isEmpty()) {
            return 'Kegiatan belum memiliki tahapan kegiatan.';
        }

        $requiresPhoto = str_contains(mb_strtolower((string) $this->bidang?->nama_bidang), 'pembangunan');
        $previousStageDate = null;

        foreach ($this->tahapKegiatans as $stage) {
            $stageDate = $stage->tanggal?->toDateString();
            if (! $stageDate || $stageDate < $this->tanggal_mulai->toDateString() || $stageDate > $this->tanggal_selesai->toDateString()) {
                return 'Tanggal setiap tahapan kegiatan harus berada dalam rentang tanggal mulai dan tanggal selesai kegiatan.';
            }
            if ($previousStageDate !== null && $stageDate <= $previousStageDate) {
                return 'Tanggal tahapan kegiatan harus berurutan dan setiap tahapan berikutnya harus lebih akhir.';
            }
            $previousStageDate = $stageDate;

            if (! $stage->hasVerifiedSpjDocuments()) {
                return 'Semua PDF wajib pada setiap tahap harus lolos validasi Sekdes terlebih dahulu.';
            }

            if ($requiresPhoto && $stage->foto->isEmpty()) {
                return 'Setiap tahap bidang Pembangunan harus memiliki minimal satu foto dokumentasi.';
            }

            if ($stage->status_persetujuan_kades !== 'disetujui') {
                return 'Semua tahap harus disetujui Kades sebelum SPJ kegiatan ditandai selesai.';
            }
        }

        return null;
    }

    public function canBeArchived(): bool
    {
        return $this->archiveEligibilityIssue() === null;
    }
}
