<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EksemplarBuku extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'eksemplar_buku';

    protected $fillable = [
        'buku_id',
        'rak_id',
        'kode_barcode',
        'kondisi',
        'status',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }

    public function rak(): BelongsTo
    {
        return $this->belongsTo(RakBuku::class, 'rak_id', 'id');
    }

    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class, 'eksemplar_id', 'id');
    }
}