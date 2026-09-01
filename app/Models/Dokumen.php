<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumens';

    protected $fillable = [
        'kegiatan_id',
        'checklist_kegiatan_id',
        'nama_file_original',
        'storage_path',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    /**
     * Get the kegiatan that owns the dokumen.
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    /**
     * Get the checklist kegiatan associated with the dokumen.
     */
    public function checklistKegiatan()
    {
        return $this->belongsTo(ChecklistKegiatan::class, 'checklist_kegiatan_id');
    }

    /**
     * Get the user that uploaded the dokumen.
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
