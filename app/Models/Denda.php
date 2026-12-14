<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Denda extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'denda';

    protected $fillable = [
        'detail_pengembalian_id',
        'jenis_denda',
        'jumlah_dibayar',
        'nominal_total',
        'status_pembayaran',
        'tgl_pembayaran',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_dibayar' => 'decimal:2',
            'nominal_total'  => 'integer',
            'tgl_pembayaran' => 'datetime',
        ];
    }

    public function detailPengembalian(): BelongsTo
    {
        return $this->belongsTo(DetailPengembalian::class, 'detail_pengembalian_id', 'id');
    }
}