<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class AdUlasanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->per_page, [10, 25, 50]) ? (int) $request->per_page : 10;

        $ulasans = Ulasan::with(['user', 'pesanan.layanan'])
            ->when($request->q, function ($q, $kw) {
                $q->where('isi_ulasan', 'like', "%{$kw}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$kw}%"));
            })
            ->when($request->rating, fn($q, $r) => $q->where('rating', $r))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.dashboardulasan', ['ulasans' => $ulasans]);
    }
}
