<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapDokumentasi extends Model
{
    use HasFactory;

    protected $table = 'tahap_dokumentasis';

    protected $fillable = [
        'kegiatan_id',
        'nama_tahap',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Get the kegiatan that owns the tahap dokumentasi.
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the foto dokumentasis for the tahap.
     */
    public function fotoDokumentasis()
    {
        return $this->hasMany(FotoDokumentasi::class, 'tahap_id');
    }
}
