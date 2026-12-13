<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use App\Models\Concerns\HasEntityPrimaryKey;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasEntityPrimaryKey;

    protected $table = 'user';

    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'password',
        'role',
        'pengelola_akun',
        'kode_pemulihan',
    ];

    public $timestamps = false;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'kode_pemulihan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'pengelola_akun' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAccountManager(): bool
    {
        return $this->hasRole('perangkat_desa') && (bool) $this->pengelola_akun;
    }

    public function rotateRememberTokenIfSet(): void
    {
        $storedToken = static::query()->whereKey($this->getKey())->value($this->getRememberTokenName());
        $this->setRememberToken(is_string($storedToken) && $storedToken !== '' ? Str::random(60) : null);
    }
}
