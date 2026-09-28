<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatans';

    protected $fillable = [
        'bidang_id',
        'nama_kegiatan',
        'tahun',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status_kegiatan',
        'anggaran',
        'anggaran_awal',
        'is_archived',
        'created_by',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'anggaran' => 'integer',
        'anggaran_awal' => 'integer',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_archived' => 'boolean',
    ];

    /**
     * Get the bidang that owns the kegiatan.
     */
    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    /**
     * Get the user that created the kegiatan.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the kegiatan jenis belanjas.
     */
    public function kegiatanJenisBelanjas()
    {
        return $this->hasMany(KegiatanJenisBelanja::class, 'kegiatan_id');
    }

    /**
     * The jenis belanjas that belong to the kegiatan.
     */
    public function jenisBelanjas()
    {
        return $this->belongsToMany(JenisBelanja::class, 'kegiatan_jenis_belanja', 'kegiatan_id', 'jenis_belanja_id')
                    ->withTimestamps();
    }

    /**
     * Get the dokumens for the kegiatan.
     */
    public function dokumens()
    {
        return $this->hasMany(Dokumen::class, 'kegiatan_id');
    }

    /**
     * Get the tahap dokumentasis for the kegiatan.
     */
    public function tahapDokumentasis()
    {
        return $this->hasMany(TahapDokumentasi::class, 'kegiatan_id');
    }

    /**
     * Get all foto dokumentasis for the kegiatan through tahap.
     */
    public function fotoDokumentasis()
    {
        return $this->hasManyThrough(FotoDokumentasi::class, TahapDokumentasi::class, 'kegiatan_id', 'tahap_id');
    }
}
