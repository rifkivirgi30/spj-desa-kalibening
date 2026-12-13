<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasEntityPrimaryKey;

class FotoTahapKegiatan extends Model
{
    use HasEntityPrimaryKey;

    protected $table = 'foto_kegiatan';

    protected $primaryKey = 'foto_kegiatan_id';

    public $timestamps = false;

    protected $fillable = ['tahapan_kegiatan_id', 'nama_file', 'lokasi_penyimpanan', 'ukuran_file'];

    protected $casts = ['ukuran_file' => 'integer'];

    public function tahap(): BelongsTo
    {
        return $this->belongsTo(TahapKegiatan::class, 'tahapan_kegiatan_id');
    }
}
