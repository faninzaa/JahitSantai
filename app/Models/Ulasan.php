<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = ['user_id', 'pesanan_id', 'rating', 'isi_ulasan', 'waktu', 'tampil'];

    protected $casts = [
        'waktu' => 'datetime',
        'tampil' => 'boolean',
    ];

    public function scopeTampil($query)
    {
        return $query->where('tampil', true);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}