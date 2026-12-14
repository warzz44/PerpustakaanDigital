<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjaman';

    public $timestamps = false;

    protected $fillable = [
        'peminjaman_id',
        'eksemplar_id',
        'status',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id');
    }

    public function eksemplar(): BelongsTo
    {
        return $this->belongsTo(EksemplarBuku::class, 'eksemplar_id', 'id');
    }

    public function detailPengembalian(): HasOne
    {
        return $this->hasOne(DetailPengembalian::class, 'detail_peminjaman_id', 'id');
    }
}   