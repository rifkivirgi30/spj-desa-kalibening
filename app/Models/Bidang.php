<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    protected $table = 'bidangs';

    protected $fillable = [
        'nama_bidang',
        'deskripsi',
    ];

    /**
     * Get the kegiatans for the bidang.
     */
    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'bidang_id');
    }
}
