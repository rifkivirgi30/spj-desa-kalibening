<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoDokumentasi extends Model
{
    use HasFactory;

    protected $table = 'foto_dokumentasis';

    protected $fillable = [
        'tahap_id',
        'nama_file_original',
        'storage_path',
        'file_size',
        'uploaded_by',
        'progress_percentage',
        'keterangan',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'progress_percentage' => 'integer',
    ];

    /**
     * Get the tahap dokumentasi associated with the foto.
     */
    public function tahapDokumentasi()
    {
        return $this->belongsTo(TahapDokumentasi::class, 'tahap_id');
    }

    /**
     * Get the user that uploaded the foto.
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
