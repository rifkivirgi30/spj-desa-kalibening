<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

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
}
