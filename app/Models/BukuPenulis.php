<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class BukuPenulis extends Pivot
{
    protected $table = 'buku_penulis';

    public $timestamps = false;

    protected $fillable = [
        'buku_id',
        'penulis_id',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(Author::class, 'penulis_id', 'id');
    }
}