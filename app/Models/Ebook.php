<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ebook extends Model
{
    use HasFactory;

    protected $table = 'ebooks';

    protected $fillable = [
        'buku_id',
        'file_ebooks',
        'format_file',
        'ukuran file',
    ];

    protected function casts(): array
    {
        return [
            'ukuran file' => 'decimal:2',
        ];
    }

    public function getUkuranFileAttribute()
    {
        return $this->attributes['ukuran file'] ?? null;
    }

    public function setUkuranFileAttribute($value): void
    {
        $this->attributes['ukuran file'] = $value;
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'buku_id', 'id');
    }
}