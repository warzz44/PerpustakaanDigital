<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailPengembalian extends Model
{
    use HasFactory;

    protected $table = 'detail_pengembalian';

    public $timestamps = false;

    protected $fillable = [
        'pengembalian_id',
        'detail_peminjaman_id',
        'status_penyelesaian',
        'catatan_kondisi',
    ];

    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class, 'pengembalian_id', 'id');
    }

    public function detailPeminjaman(): BelongsTo
    {
        return $this->belongsTo(DetailPeminjaman::class, 'detail_peminjaman_id', 'id');
    }

    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class, 'detail_pengembalian_id', 'id');
    }
}