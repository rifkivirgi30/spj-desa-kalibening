<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateKelengkapan extends Model
{
    use HasFactory;

    protected $table = 'template_kelengkapans';

    protected $fillable = [
        'jenis_belanja_id',
        'nama_dokumen',
        'deskripsi',
        'is_wajib',
        'urutan',
    ];

    protected $casts = [
        'is_wajib' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Get the jenis belanja that owns the template kelengkapan.
     */
    public function jenisBelanja()
    {
        return $this->belongsTo(JenisBelanja::class, 'jenis_belanja_id');
    }
}
