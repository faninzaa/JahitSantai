<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ulasan;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $guarded = [];

    protected $casts = [
        'perkiraan_kain' => 'float',
        'meter_kain' => 'float',
        'harga_jasa' => 'integer',
        'harga_kain' => 'integer',
        'kain_dikirim_at' => 'datetime',
        'sampel_dikirim_at' => 'datetime',
    ];

    public static array $alur = [
        'menunggu_konfirmasi' => ['menunggu_pembayaran', 'batal'],
        'menunggu_pembayaran' => ['paid', 'batal'],
        'pending' => ['paid', 'batal'],
        'paid' => ['diproses'],
        'diproses' => ['selesai'],
        'selesai' => [],
        'batal' => [],
    ];

    public static array $kelompok = [
        'belum-bayar' => ['menunggu_konfirmasi', 'menunggu_pembayaran', 'pending'],
        'diproses' => ['paid', 'diproses'],
        'selesai' => ['selesai'],
        'batal' => ['batal'],
    ];

    public function bolehKe(string $baru): bool
    {
        return in_array($baru, self::$alur[$this->status] ?? [], true);
    }
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function getKelompokStatusAttribute(): string
    {
        foreach (self::$kelompok as $key => $list) {
            if (in_array($this->status, $list)) {
                return $key;
            }
        }
        return 'lainnya';
    }

    public function getLabelStatusAttribute(): string
    {
        // status baru punya label sendiri
        return match ($this->status) {
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            default => match ($this->kelompok_status) {
                    'belum-lunas' => 'Belum Lunas',
                    'diproses' => 'Proses',
                    'selesai' => 'Selesai',
                    'batal' => 'Dibatalkan',
                    default => ucfirst((string) $this->status),
                },
        };
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}