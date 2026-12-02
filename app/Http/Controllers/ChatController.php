<?php

namespace App\Http\Controllers;

use App\Models\Percakapan;
use App\Models\Pesanan;
use App\Models\PesanChat;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private function adalahAdmin(): bool
    {
        return auth()->user()->role === 'admin';
    }

    private function otorisasi(Percakapan $percakapan): void
    {
        abort_unless(
            $this->adalahAdmin() || $percakapan->user_id === auth()->id(),
            403
        );
    }

    public function umum()
    {
        $percakapan = Percakapan::firstOrCreate(
            ['user_id' => auth()->id(), 'pesanan_id' => null],
            ['status' => 'aktif']
        );

        return view('chat.show', compact('percakapan'));
    }

    public function pesananAdmin(Pesanan $pesanan)
    {
        $percakapan = Percakapan::firstOrCreate(
            ['user_id' => $pesanan->user_id, 'pesanan_id' => $pesanan->id],
            ['status' => 'aktif']
        );

        return redirect()->route('admin.chat.tampil', $percakapan);
    }

    public function pesanan(Pesanan $pesanan)
    {
        abort_unless(
            $this->adalahAdmin() || $pesanan->user_id === auth()->id(),
            403
        );

        $percakapan = Percakapan::firstOrCreate([
            'user_id' => $pesanan->user_id,
            'pesanan_id' => $pesanan->id,
        ]);

        return view('chat.show', compact('percakapan'));
    }

    private function daftar($aktifId = null)
    {
        return Percakapan::with(['user', 'pesanan', 'pesanTerakhir'])
            ->where(fn($q) => $q->has('pesan')->orWhere('id', $aktifId))
            ->withMax('pesan', 'created_at')
            ->withCount([
                'pesan as belum_dibaca' => function ($q) {
                    $q->whereNull('dibaca_at')
                        ->whereColumn('pesan_chats.pengirim_id', 'percakapans.user_id');
                }
            ])
            ->orderByDesc('pesan_max_created_at')
            ->get();
    }

    private function tabs(): array
    {
        return ['semua' => 'Semua', 'pesanan' => 'Pesanan', 'umum' => 'Umum'];
    }

    public function inbox()
    {
        return view('chat.admin', [
            'user' => auth()->user(),
            'tabs' => $this->tabs(),
            'percakapans' => $this->daftar(),
            'aktif' => null,
        ]);
    }

    public function tampil(Percakapan $percakapan)
    {
        return view('chat.admin', [
            'user' => auth()->user(),
            'tabs' => $this->tabs(),
            'percakapans' => $this->daftar($percakapan->id),
            'aktif' => $percakapan,
        ]);
    }

    public function ambil(Request $request, Percakapan $percakapan)
    {
        $this->otorisasi($percakapan);

        $setelah = (int) $request->query('setelah', 0);

        $percakapan->pesan()
            ->where('pengirim_id', '!=', auth()->id())
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $pesan = $percakapan->pesan()
            ->with('pengirim:id,name')
            ->where('id', '>', $setelah)
            ->orderBy('id')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'isi' => $p->isi,
                'saya' => $p->pengirim_id === auth()->id(),
                'tanggal' => $p->created_at->format('Y-m-d'),
                'jam' => $p->created_at->format('H:i'),
            ]);
        return response()->json($pesan);
    }

    public function kirim(Request $request, Percakapan $percakapan)
    {
        $this->otorisasi($percakapan);

        if (!$percakapan->bisaDibalas()) {
            return response()->json(['error' => 'Chat ini sudah ditutup.'], 422);
        }

        $data = $request->validate(['isi' => 'required|string|max:2000']);

        $percakapan->pesan()->create([
            'pengirim_id' => auth()->id(),
            'isi' => $data['isi'],
        ]);

        return response()->json(['ok' => true]);
    }

    public function notif()
    {
        $q = PesanChat::whereNull('dibaca_at')
            ->where('pengirim_id', '!=', auth()->id());

        if (!$this->adalahAdmin()) {
            $q->whereHas('percakapan', fn($x) => $x->where('user_id', auth()->id()));
        }

        $jumlah = (clone $q)->count();

        if ($this->adalahAdmin()) {
            $url = route('admin.chat.inbox');
        } else {
            $terakhir = (clone $q)->with('percakapan')->latest('id')->first();
            $url = ($terakhir && $terakhir->percakapan->pesanan_id)
                ? route('chat.pesanan', $terakhir->percakapan->pesanan_id)
                : route('chat.umum');
        }

        return response()->json(['jumlah' => $jumlah, 'url' => $url]);
    }
}