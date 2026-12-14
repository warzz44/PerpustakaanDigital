<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class BukuKategori extends Pivot
{
    protected $table = 'buku_kategori';

    public $timestamps = false;

    protected $fillable = [
        'buku_id',
        'kategori_id',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id', 'id');
    }
}