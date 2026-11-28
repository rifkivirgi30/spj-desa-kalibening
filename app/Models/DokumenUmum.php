<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenUmum extends Model
{
    protected $table = 'dokumen_umum';

    public $timestamps = false;

    protected $fillable = [
        'tahapan_kegiatan_id', 'nama_file', 'lokasi_penyimpanan',
        'ukuran_file', 'status_validasi', 'catatan_validasi', 'diverifikasi_pada',
    ];

    protected $casts = ['ukuran_file' => 'integer', 'diverifikasi_pada' => 'datetime'];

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

}
