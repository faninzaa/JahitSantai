<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Percakapan extends Model
{
    protected $fillable = ['user_id', 'pesanan_id', 'status'];

    public function pesan()
    {
        return $this->hasMany(PesanChat::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
    public function bisaDibalas(): bool
    {
        if (!$this->pesanan_id) {
            return $this->status !== 'selesai';
        }

        return in_array(
            $this->pesanan->status ?? '',
            Pesanan::$kelompok['diproses'],
            true
        );
    }
    public function pesanTerakhir()
    {
        return $this->hasOne(PesanChat::class)->latestOfMany();
    }
}
