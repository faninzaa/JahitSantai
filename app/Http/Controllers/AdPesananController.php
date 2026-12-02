<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\PesanChat;
use Illuminate\Http\Request;

class AdPesananController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->per_page, [10, 25, 50])
            ? (int) $request->per_page
            : 10;

        $orders = Pesanan::with(['layanan'])
            ->select('pesanan.*')
            ->addSelect([
                'chat_belum_dibaca' => PesanChat::selectRaw('count(*)')
                    ->join('percakapans', 'percakapans.id', '=', 'pesan_chats.percakapan_id')
                    ->whereColumn('percakapans.pesanan_id', 'pesanan.id')
                    ->whereNull('pesan_chats.dibaca_at')
                    ->whereColumn('pesan_chats.pengirim_id', 'percakapans.user_id')
            ])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('order_id', 'like', "%{$q}%")
                        ->orWhere('nama_penerima', 'like', "%{$q}%")
                        ->orWhereHas('layanan', fn($l) => $l->where('nama_layanan', 'like', "%{$q}%"));
                });
            })
            ->when($request->layanan, fn($query, $id) => $query->where('layanan_id', $id))
            ->when($request->status, fn($query, $s) => $query->where('status', $s))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $stats = [
            'total' => Pesanan::count(),
            'pending' => Pesanan::whereIn('status', ['menunggu_konfirmasi', 'menunggu_pembayaran', 'pending'])->count(),
            'proses' => Pesanan::whereIn('status', ['paid', 'diproses'])->count(),
            'pendapatan' => Pesanan::whereIn('status', ['paid', 'diproses', 'selesai'])->sum('total'),
        ];
        $stats['pendapatan_fmt'] = 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.');

        return view('admin.dashboardpesanan', [
            'orders' => $orders,
            'stats' => $stats,
            'layanans' => Layanan::orderBy('nama_layanan')->get(),
        ]);
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return back()->with('success', 'Pesanan berhasil dihapus.');
    }

    private function ringkas(int $n): string
    {
        if ($n >= 1_000_000)
            return rtrim(rtrim(number_format($n / 1_000_000, 1, ',', ''), '0'), ',') . ' JT';
        if ($n >= 1_000)
            return rtrim(rtrim(number_format($n / 1_000, 1, ',', ''), '0'), ',') . ' K';
        return (string) $n;
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu_konfirmasi') {
            return response()->json([
                'message' => 'Harga hanya bisa diubah saat status Menunggu Konfirmasi.',
            ], 422);
        }

        $data = $request->validate([
            'harga_jasa' => 'required|integer|min:1',
            'harga_kain' => 'nullable|integer|min:0',
            'meter_kain' => 'nullable|numeric|min:0',
            'kirim' => 'nullable|boolean',
        ]);

        $total = (int) $data['harga_jasa'] + (int) ($data['harga_kain'] ?? 0);

        $update = [
            'harga_jasa' => (int) $data['harga_jasa'],
            'harga_kain' => (int) ($data['harga_kain'] ?? 0),
            'meter_kain' => $data['meter_kain'] ?? null,
            'total' => $total,
        ];

        if (!empty($data['kirim'])) {
            $update['status'] = 'menunggu_pembayaran';
            $update['snap_token'] = null;
        }

        $pesanan->update($update);

        return response()->json(['ok' => true, 'total' => $total]);
    }
}