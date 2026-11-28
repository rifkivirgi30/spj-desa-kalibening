<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoTahapKegiatan extends Model
{
    protected $table = 'foto_kegiatan';

    public $timestamps = false;

    protected $fillable = ['tahapan_kegiatan_id', 'nama_file', 'lokasi_penyimpanan', 'ukuran_file'];

    protected $casts = ['ukuran_file' => 'integer'];

    public function tahap(): BelongsTo
    {
        return $this->belongsTo(TahapKegiatan::class, 'tahapan_kegiatan_id');
    }
}
