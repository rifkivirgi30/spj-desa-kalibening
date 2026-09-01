<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBelanja extends Model
{
    use HasFactory;

    protected $table = 'jenis_belanjas';

    protected $fillable = [
        'nama_jenis_belanja',
        'deskripsi',
    ];

    /**
     * Get the template kelengkapans for the jenis belanja.
     */
    public function templateKelengkapans()
    {
        return $this->hasMany(TemplateKelengkapan::class, 'jenis_belanja_id');
    }

    /**
     * Get the kegiatan jenis belanjas.
     */
    public function kegiatanJenisBelanjas()
    {
        return $this->hasMany(KegiatanJenisBelanja::class, 'jenis_belanja_id');
    }

    /**
     * The kegiatans that belong to the jenis belanja.
     */
    public function kegiatans()
    {
        return $this->belongsToMany(Kegiatan::class, 'kegiatan_jenis_belanja', 'jenis_belanja_id', 'kegiatan_id')
                    ->withTimestamps();
    }
}
