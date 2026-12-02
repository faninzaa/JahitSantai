<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanChat extends Model
{
    protected $fillable = ['percakapan_id', 'pengirim_id', 'isi', 'gambar', 'dibaca_at'];

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
    public function percakapan()
    {
        return $this->belongsTo(Percakapan::class);
    }
}
