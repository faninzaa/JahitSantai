<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\ProfilUkuran;
use App\Models\UkuranAtas;
use App\Models\UkuranBawah;
use App\Models\User;
use App\Notifications\BarangDikirim;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PesananController extends Controller
{
    public function create(Request $request)
    {
        $layanan = Layanan::findOrFail($request->query('layanan'));
        return view('pesanan', compact('layanan'));
    }

    public function store(Request $request)
    {
        $layanan = Layanan::findOrFail($request->layanan_id);
        $tipe = $layanan->tipe_ukuran;
        $kustom = $this->isKustom($layanan);

        $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'desain' => 'nullable|image|max:4096',
            'sumber_kain' => $kustom ? 'required|in:pelanggan,penjahit' : 'nullable|in:pelanggan,penjahit',
            'metode_ukur' => $kustom ? 'required|in:ukur_sendiri,sampel' : 'nullable|in:ukur_sendiri,sampel',
            'catatan_warna' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $fieldAtas = [
            'lingkar_dada',
            'lebar_dada',
            'panjang_dada',
            'lebar_punggung',
            'panjang_punggung',
            'lebar_bahu',
            'lingkar_pinggang',
            'lingkar_siku',
            'lingkar_lengan',
            'panjang_siku',
            'panjang_lengan',
            'panjang_baju',
        ];
        $fieldBawah = [
            'lingkar_panggul1',
            'lingkar_panggul2',
            'ban',
            'panggul1',
            'panggul2',
            'panjang_rok',
        ];

        $ukuranDiisi = !$kustom || $request->metode_ukur === 'ukur_sendiri';

        $pesanan = DB::transaction(function () use ($request, $layanan, $tipe, $fieldAtas, $fieldBawah, $kustom, $ukuranDiisi) {
            $profil = ProfilUkuran::create([
                'user_id' => auth()->id(),
                'nama_profil' => ($ukuranDiisi ? 'Pesanan ' : 'Sampel baju ') . now()->format('d-m-Y H:i'),
                'waktu' => now(),
            ]);

            if ($ukuranDiisi) {
                if (in_array($tipe, ['atas', 'keduanya'])) {
                    UkuranAtas::create(['profil_ukuran_id' => $profil->id] + $request->only($fieldAtas));
                }
                if ($tipe === 'bawah') {
                    UkuranAtas::create([
                        'profil_ukuran_id' => $profil->id,
                        'lingkar_pinggang' => $request->lingkar_pinggang,
                    ]);
                }
                if (in_array($tipe, ['bawah', 'keduanya'])) {
                    UkuranBawah::create(['profil_ukuran_id' => $profil->id] + $request->only($fieldBawah));
                }
            }

            $harga = (int) preg_replace('/[^0-9]/', '', $layanan->harga);

            $desain = $request->hasFile('desain')
                ? $request->file('desain')->store('desain', 'public')
                : null;

            return Pesanan::create([
                'user_id' => auth()->id(),
                'layanan_id' => $layanan->id,
                'profil_ukuran_id' => $profil->id,
                'order_id' => 'JS-' . strtoupper(uniqid()),
                'nama_penerima' => $request->nama_penerima,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'status' => $kustom ? 'menunggu_konfirmasi' : 'pending',
                'total' => $kustom ? 0 : $harga,
                'catatan' => $request->catatan,
                'perkiraan_kain' => $request->perkiraan_kain ?: null,
                'sumber_kain' => $kustom ? $request->sumber_kain : null,
                'metode_ukur' => $kustom ? $request->metode_ukur : null,
                'catatan_warna' => $kustom ? $request->catatan_warna : null,
                'desain' => $kustom ? $desain : null,
                'waktu' => now(),
            ]);
        });

        if ($kustom) {
            return redirect()->route('pesanan.menunggu', $pesanan->id);
        }

        $this->buatSnapToken($pesanan);

        return redirect()->route('pesanan.bayar', $pesanan->id);
    }

    public function bayar(Pesanan $pesanan)
    {
        abort_if((int) $pesanan->user_id !== (int) auth()->id(), 403);

        if ($pesanan->status === 'menunggu_konfirmasi') {
            return redirect($this->halamanRiwayat())
                ->with('error', 'Pesanan masih menunggu konfirmasi penjahit.');
        }

        if (!in_array($pesanan->status, ['pending', 'menunggu_pembayaran'])) {
            return redirect($this->halamanRiwayat());
        }

        if ((int) $pesanan->total <= 0) {
            return redirect($this->halamanRiwayat())
                ->with('error', 'Total harga belum diisi penjahit.');
        }

        if (!$pesanan->snap_token) {
            $this->buatSnapToken($pesanan);
        }

        return view('pesanan.bayar', compact('pesanan'));
    }

    public function menunggu(Pesanan $pesanan)
    {
        abort_if((int) $pesanan->user_id !== (int) auth()->id(), 403);

        if ($pesanan->status !== 'menunggu_konfirmasi') {
            return redirect($this->halamanRiwayat());
        }

        return view('pesanan.menunggu', compact('pesanan'));
    }

    public function sukses(Pesanan $pesanan)
    {
        abort_if((int) $pesanan->user_id !== (int) auth()->id(), 403);

        if (in_array($pesanan->status, ['pending', 'menunggu_pembayaran']) && $pesanan->order_id) {
            try {
                $this->configMidtrans();

                $res = Transaction::status($pesanan->order_id);
                $ts = is_object($res) ? $res->transaction_status : ($res['transaction_status'] ?? null);

                if (in_array($ts, ['settlement', 'capture'])) {
                    $pesanan->update(['status' => 'paid']);
                } elseif (in_array($ts, ['deny', 'cancel', 'expire'])) {
                    $pesanan->update(['status' => 'batal']);
                }
            } catch (\Throwable $e) {
                \Log::warning('Cek status Midtrans gagal: ' . $e->getMessage());
            }
        }

        $noPesanan = $pesanan->order_id;
        $total = $pesanan->total;
        $metode = 'Midtrans';
        $status = $pesanan->status;

        return view('pesanan.sukses', compact('pesanan', 'noPesanan', 'total', 'metode', 'status'));
    }

    public function notification(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');

        $signature = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        if ($signature !== $request->signature_key) {
            abort(403);
        }

        $pesanan = Pesanan::where('order_id', $request->order_id)->firstOrFail();

        $status = match ($request->transaction_status) {
            'settlement', 'capture' => 'paid',
            'deny', 'cancel', 'expire' => 'batal',
            default => $pesanan->status,
        };

        if (in_array($pesanan->status, ['pending', 'menunggu_pembayaran', 'batal'])) {
            $pesanan->update(['status' => $status]);
        }

        return response()->json(['ok' => true]);
    }

    private function isKustom(Layanan $layanan): bool
    {
        return strtolower($layanan->kategori ?? 'permak') !== 'permak';
    }

    private function configMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    private function buatSnapToken(Pesanan $pesanan): string
    {
        $this->configMidtrans();

        $token = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $pesanan->order_id,
                'gross_amount' => (int) $pesanan->total,
            ],
            'customer_details' => [
                'first_name' => $pesanan->nama_penerima,
                'phone' => $pesanan->no_hp,
            ],
        ]);

        $pesanan->update(['snap_token' => $token]);

        return $token;
    }

    private function halamanRiwayat(): string
    {
        return Route::has('pesanan.index') ? route('pesanan.index') : route('profil.show');
    }

    public function kirimBarang(Pesanan $pesanan, string $jenis)
    {
        abort_unless($pesanan->user_id === auth()->id(), 403);
        abort_unless(in_array($jenis, ['kain', 'sampel']), 404);

        $kolom = $jenis === 'kain' ? 'kain_dikirim_at' : 'sampel_dikirim_at';
        if ($pesanan->$kolom)
            return back();

        $pesanan->update([$kolom => now()]);

        Notification::send(
            User::where('role', 'admin')->get(),
            new BarangDikirim($pesanan, $jenis)
        );

        return back()->with('success', 'Konfirmasi pengiriman sudah diteruskan ke penjahit.');
    }
}