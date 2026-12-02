<?php

namespace App\Http\Controllers;
use App\Models\Ulasan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function beranda()
    {
        return view('beranda', $this->dataBeranda());
    }

    public function berandablmlogin()
    {
        return view('berandablmlogin', $this->dataBeranda());
    }

    private function dataBeranda(): array
    {
        $layananUnggulan = Layanan::where('is_published', 1)
            ->withAvg(['ulasan as rating_avg' => fn($q) => $q->where('ulasan.tampil', true)], 'rating')
            ->withCount(['ulasan as ulasan_total' => fn($q) => $q->where('ulasan.tampil', true)])
            ->orderByDesc('rating_avg')
            ->orderByDesc('ulasan_total')
            ->take(4)
            ->get();

        $testimoni = Ulasan::with('user')
            ->tampil()
            ->orderByDesc('rating')
            ->latest('waktu')
            ->take(4)
            ->get();

        return compact('layananUnggulan', 'testimoni');
    }

    public function ulasan()
    {
        $testimoni = Ulasan::with('user')
            ->orderByDesc('rating')
            ->latest('waktu')
            ->take(4)
            ->get();

        return view('beranda', compact('layananUnggulan', 'testimoni'));
    }

    public function ulasanblmlogin()
    {
        $testimoni = Ulasan::with('user')
            ->orderByDesc('rating')
            ->latest('waktu')
            ->take(4)
            ->get();

        return view('berandablmlogin', compact('layananUnggulan', 'testimoni'));
    }

    public function index(Request $request)
    {
        $query = Layanan::where('is_published', 1);

        if ($request->filled('q')) {
            $query->where('nama_layanan', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $items = $query->paginate(8)->withQueryString();

        return view('layanan', compact('items'));
    }

    // Untuk halaman detail /layanan/{id}
    public function show($id)
    {
        $layanan = Layanan::where('is_published', 1)->findOrFail($id);

        $ulasanQuery = Ulasan::whereHas('pesanan', fn($q) => $q->where('layanan_id', $layanan->id));

        $jumlahUlasan = (clone $ulasanQuery)->count();
        $ratingRata = $jumlahUlasan ? round((clone $ulasanQuery)->avg('rating'), 1) : null;

        $ulasan = $ulasanQuery->with('user')->latest('waktu')->take(10)->get();

        return view('detaillayanan', compact('layanan', 'ulasan', 'jumlahUlasan', 'ratingRata'));
    }
    // ==== TAMBAHAN BARU: untuk halaman /layananblmlogin ====
    public function indexBlmLogin(Request $request)
    {
        $query = Layanan::where('is_published', 1);

        if ($request->filled('q')) {
            $query->where('nama_layanan', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $items = $query->paginate(8)->withQueryString();

        return view('layananblmlogin', compact('items'));
    }
}