<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBelanja extends Model
{
    use HasFactory;

    protected $table = 'jenis_belanja';

    public $timestamps = false;

    protected $fillable = [
        'kode',
        'nama_jenis_belanja',
        'parent_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('kode');
    }

    public function ancestors(): array
    {
        $ancestors = [];
        $parent = $this->parent;
        $seen = [$this->id => true];

        while ($parent && !isset($seen[$parent->id])) {
            $ancestors[] = $parent;
            $seen[$parent->id] = true;
            $parent = $parent->parent;
        }

        return $ancestors;
    }

    public function level(): int
    {
        return count($this->ancestors()) + 1;
    }

    public function isAllocatable(): bool
    {
        return $this->level() === 3 && !$this->children()->exists();
    }

}
