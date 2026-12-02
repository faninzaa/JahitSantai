<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Notifications\StatusPesananBerubah;

class AdPesananStatusController extends Controller
{
    public const STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'pending' => 'Pending',
        'paid' => 'Dibayar',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUS))],
        ]);

        $baru = $data['status'];

        if (!$pesanan->bolehKe($baru)) {
            return response()->json([
                'ok' => false,
                'message' => 'Status tidak bisa diubah dari "'
                    . (self::STATUS[$pesanan->status] ?? $pesanan->status)
                    . '" ke "' . self::STATUS[$baru] . '".',
            ], 422);
        }

        if ($baru === 'menunggu_pembayaran' && (int) $pesanan->total <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Isi total harga dulu lewat tombol Ubah sebelum meminta pembayaran.',
            ], 422);
        }

        $pesanan->update(['status' => $baru]);

        try {
            $pesanan->user?->notify(new StatusPesananBerubah($pesanan));
        } catch (\Throwable $e) {
            \Log::warning('Notif status pesanan gagal: ' . $e->getMessage());
        }

        return response()->json([
            'ok' => true,
            'status' => $pesanan->status,
            'label' => self::STATUS[$pesanan->status],
        ]);
    }
}