<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengembalian';

    protected $fillable = [
        'kode_pengembalian',
        'peminjaman_id',
        'petugas_id',
        'waktu_pengembalian',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pengembalian' => 'datetime',
        ];
    }

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id', 'id');
    }

    public function detailPengembalian(): HasOne
    {
        return $this->hasOne(DetailPengembalian::class, 'pengembalian_id', 'id');
    }

    public function detailPengembalianList(): HasMany
    {
        return $this->hasMany(DetailPengembalian::class, 'pengembalian_id', 'id');
    }
}