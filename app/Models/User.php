<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'email_verified_at',
        'password',
        'role_id',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'last_login'        => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class, 'user_id', 'id');
    }

    public function peminjamanSebagaiAnggota(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id', 'id');
    }

    public function peminjamanSebagaiPetugas(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'petugas_id', 'id');
    }

    public function pengembalianSebagaiPetugas(): HasMany
    {
        return $this->hasMany(Pengembalian::class, 'petugas_id', 'id');
    }
}