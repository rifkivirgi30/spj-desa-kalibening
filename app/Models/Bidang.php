<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasEntityPrimaryKey;

class Bidang extends Model
{
    use HasFactory;
    use HasEntityPrimaryKey;

    protected $table = 'bidang';

    protected $primaryKey = 'bidang_id';

    public $timestamps = false;

    protected $fillable = [
        'nama_bidang',
    ];

    /**
     * Get the kegiatans for the bidang.
     */
    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'bidang_id');
    }
}
