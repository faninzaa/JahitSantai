<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'tipe_ukuran',
        'deskripsi',
        'harga',
        'estimasi_waktu',
        'gambar',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function ulasan(): HasManyThrough
    {
        return $this->hasManyThrough(Ulasan::class, Pesanan::class);
    }
}