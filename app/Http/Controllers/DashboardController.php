<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Grafik: jumlah pesanan 6 bulan terakhir =====
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $start = now()->startOfMonth()->subMonths(5);

        $rows = Pesanan::where('created_at', '>=', $start)->get(['created_at']);

        $chartLabels = [];
        $chartData = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $start->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $chartLabels[] = $namaBulan[$m->month - 1] . ' ' . $m->format('y');
            $chartData[] = $rows->filter(fn($r) => $r->created_at->format('Y-m') === $key)->count();
        }

        $stats = [
            'pelanggan' => User::where('role', 'user')->count(),
            'layanan' => Layanan::count(),
        ];

        $orders = Pesanan::with('layanan')
            ->whereIn('status', ['pending', 'paid', 'diproses'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboardberanda', compact('stats', 'orders', 'chartLabels', 'chartData'));
    }
}