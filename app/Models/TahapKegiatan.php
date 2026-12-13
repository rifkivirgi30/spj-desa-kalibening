<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use App\Models\Concerns\HasEntityPrimaryKey;

class TahapKegiatan extends Model
{
    use HasEntityPrimaryKey;

    protected $table = 'tahapan_kegiatan';

    protected $primaryKey = 'tahapan_kegiatan_id';

    public $timestamps = false;

    protected $fillable = [
        'kegiatan_id', 'nomor_tahapan', 'tanggal', 'progres_fisik',
        'status_persetujuan_kades', 'catatan_kades',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nomor_tahapan' => 'integer',
        'progres_fisik' => 'integer',
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id', 'kegiatan_id');
    }

    public function jenisBelanjas(): HasMany
    {
        return $this->hasMany(DokumenJenisBelanja::class, 'tahapan_kegiatan_id');
    }

    public function realisasiBelanjas(): HasMany
    {
        return $this->jenisBelanjas();
    }

    public function dokumenSpj(): HasMany
    {
        return $this->hasMany(DokumenUmum::class, 'tahapan_kegiatan_id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoTahapKegiatan::class, 'tahapan_kegiatan_id');
    }

    public function hasVerifiedSpjDocuments(): bool
    {
        if (! $this->hasCompleteSpjDocuments()) return false;

        $general = $this->dokumenSpj->first();
        if ($general?->status_validasi !== 'lolos_verifikasi') return false;

        return $this->jenisBelanjas->every(fn (DokumenJenisBelanja $allocation) =>
            $allocation->nama_file !== null
            && $allocation->lokasi_penyimpanan !== null
            && $allocation->status_validasi === 'lolos_verifikasi'
        );
    }

    public function hasCompleteSpjDocuments(): bool
    {
        $this->loadMissing(['dokumenSpj', 'jenisBelanjas']);
        if (! $this->dokumenSpj->first()) return false;

        return $this->jenisBelanjas->every(fn (DokumenJenisBelanja $allocation) =>
            $allocation->nama_file !== null && $allocation->lokasi_penyimpanan !== null
        );
    }

    public function hasSpjDocumentsAwaitingReview(): bool
    {
        if (! $this->hasCompleteSpjDocuments()) {
            return false;
        }

        $requiredDocuments = collect([$this->dokumenSpj->first()]);
        foreach ($this->jenisBelanjas as $allocation) {
            $requiredDocuments->push($allocation->nama_file !== null ? $allocation : null);
        }

        return $requiredDocuments->contains(fn ($document) => $document && in_array(
            $document->status_validasi,
            ['menunggu_verifikasi', 'perlu_perbaikan'],
            true
        ));
    }

    public function spjDocuments(): Collection
    {
        $this->loadMissing(['dokumenSpj', 'jenisBelanjas.jenisBelanja']);
        $general = $this->dokumenSpj->first();
        $expenseFiles = $this->jenisBelanjas->filter(fn (DokumenJenisBelanja $item) => $item->nama_file !== null && $item->lokasi_penyimpanan !== null);

        return collect([$general])->filter()->concat($expenseFiles)->values();
    }

    public function shouldAppearInSekdesReview(): bool
    {
        if ($this->hasSpjDocumentsAwaitingReview()) {
            return true;
        }

        return in_array($this->status_persetujuan_kades, ['belum_diajukan', 'menunggu_persetujuan'], true)
            && $this->hasVerifiedSpjDocuments();
    }

    public function requiredSpjUnits(bool $requiresPhoto): int
    {
        return 1 + $this->jenisBelanjas->count() + ($requiresPhoto ? 1 : 0);
    }

    public function completedSpjUnits(bool $requiresPhoto = false): int
    {
        $this->loadMissing(['dokumenSpj', 'jenisBelanjas', 'foto']);

        if ($this->status_persetujuan_kades !== 'disetujui' || ! $this->hasVerifiedSpjDocuments()) {
            return 0;
        }

        if ($requiresPhoto && $this->foto->isEmpty()) {
            return 0;
        }

        return $this->requiredSpjUnits($requiresPhoto);
    }

    public function nominalRealisasiDisetujui(): int
    {
        $this->loadMissing(['jenisBelanjas', 'dokumenSpj']);
        if ($this->status_persetujuan_kades !== 'disetujui' || ! $this->hasVerifiedSpjDocuments()) return 0;

        return (int) $this->jenisBelanjas->sum('nominal_realisasi');
    }
}
