<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'books';

    protected $fillable = [
        'judul',
        'isbn',
        'tahun_terbit',
        'edisi',
        'bahasa',
        'jumlah_halaman',
        'sinopsis',
        'cover_image',
        'total_stok',
        'stok_tersedia',
        'publisher_id',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit'   => 'integer',
            'jumlah_halaman' => 'integer',
            'total_stok'     => 'integer',
            'stok_tersedia'  => 'integer',
        ];
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class, 'publisher_id', 'id');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'buku_penulis', 'buku_id', 'penulis_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'buku_kategori', 'buku_id', 'kategori_id');
    }

    public function eksemplarBuku(): HasMany
    {
        return $this->hasMany(EksemplarBuku::class, 'buku_id', 'id');
    }

    public function ebooks(): HasMany
    {
        return $this->hasMany(Ebook::class, 'buku_id', 'id');
    }
}