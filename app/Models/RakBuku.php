<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RakBuku extends Model
{
    use HasFactory;

    protected $table = 'rak_buku';

    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'deskripsi_lokasi',
    ];

    public function eksemplarBuku(): HasMany
    {
        return $this->hasMany(EksemplarBuku::class, 'rak_id', 'id');
    }
}