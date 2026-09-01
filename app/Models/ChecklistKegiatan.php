<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistKegiatan extends Model
{
    use HasFactory;

    protected $table = 'checklist_kegiatans';

    protected $fillable = [
        'kegiatan_jenis_belanja_id',
        'nama_dokumen',
        'is_wajib',
        'is_lengkap',
    ];

    protected $casts = [
        'is_wajib' => 'boolean',
        'is_lengkap' => 'boolean',
    ];

    /**
     * Get the kegiatan jenis belanja that owns the checklist.
     */
    public function kegiatanJenisBelanja()
    {
        return $this->belongsTo(KegiatanJenisBelanja::class, 'kegiatan_jenis_belanja_id');
    }

    /**
     * Get the dokumens for the checklist.
     */
    public function dokumens()
    {
        return $this->hasMany(Dokumen::class, 'checklist_kegiatan_id');
    }
}
