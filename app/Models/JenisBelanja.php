<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasEntityPrimaryKey;

class JenisBelanja extends Model
{
    use HasFactory;
    use HasEntityPrimaryKey;

    protected $table = 'jenis_belanja';

    protected $primaryKey = 'jenis_belanja_id';

    public $timestamps = false;

    protected $fillable = [
        'kode',
        'nama_jenis_belanja',
    ];

    public function level(): int
    {
        return substr_count((string) $this->kode, '.');
    }

    public function parentCode(): ?string
    {
        if ($this->level() <= 1) {
            return null;
        }

        $segments = explode('.', (string) $this->kode);
        array_pop($segments);

        return implode('.', $segments);
    }

    public function isAllocatable(): bool
    {
        return $this->level() === 3
            && preg_match('/^\d+(?:\.\d+){3}$/', (string) $this->kode) === 1;
    }
}
