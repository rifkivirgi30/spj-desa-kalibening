<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasEntityPrimaryKey;

class DokumenJenisBelanja extends Model
{
    use HasEntityPrimaryKey;

    protected $table = 'dokumen_jenis_belanja';

    protected $primaryKey = 'dokumen_jenis_belanja_id';

    public $timestamps = false;

    protected $fillable = [
        'tahapan_kegiatan_id', 'jenis_belanja_id', 'nominal_realisasi', 'nama_file',
        'lokasi_penyimpanan', 'ukuran_file', 'status_validasi', 'catatan_validasi', 'divalidasi_pada',
    ];

    protected $casts = ['nominal_realisasi' => 'integer', 'ukuran_file' => 'integer', 'divalidasi_pada' => 'datetime'];

    public function getStatusValidasiLabelAttribute(): string
    {
        return match ($this->status_validasi) {
            'lolos_verifikasi' => 'Lolos validasi',
            'menunggu_verifikasi' => 'Menunggu validasi',
            'perlu_perbaikan' => 'Perlu perbaikan',
            default => 'Belum divalidasi',
        };
    }

    public function tahap(): BelongsTo
    {
        return $this->belongsTo(TahapKegiatan::class, 'tahapan_kegiatan_id');
    }

    public function jenisBelanja(): BelongsTo
    {
        return $this->belongsTo(JenisBelanja::class, 'jenis_belanja_id');
    }
}
