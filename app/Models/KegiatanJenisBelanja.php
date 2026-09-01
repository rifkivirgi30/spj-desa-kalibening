<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanJenisBelanja extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_jenis_belanja';

    protected $fillable = [
        'kegiatan_id',
        'jenis_belanja_id',
    ];

    /**
     * Get the kegiatan.
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the jenis belanja.
     */
    public function jenisBelanja()
    {
        return $this->belongsTo(JenisBelanja::class, 'jenis_belanja_id');
    }

    /**
     * Get the checklist kegiatans.
     */
    public function checklistKegiatans()
    {
        return $this->hasMany(ChecklistKegiatan::class, 'kegiatan_jenis_belanja_id');
    }
}
