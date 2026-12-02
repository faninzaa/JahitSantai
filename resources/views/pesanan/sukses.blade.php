<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran - JahitSantai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { navy: { DEFAULT: '#1F2A44', dark: '#141B2E' } }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-[#F5F8FF] text-slate-800">

    {{-- ===================== KONTEN ===================== --}}
    <main class="max-w-xl mx-auto px-6 py-14">

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 text-center">

            {{-- Ikon + judul sesuai status --}}
            @if ($status === 'paid' || $status === 'diproses' || $status === 'selesai')
                <div class="mx-auto w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12l5 5L20 7" />
                    </svg>
                </div>
                <h1 class="mt-5 text-2xl font-bold text-slate-900">Pembayaran Berhasil</h1>
                <p class="mt-2 text-slate-500">Terima kasih! Pesanan kamu sudah kami terima dan akan segera diproses.</p>
            @elseif ($status === 'pending')
                <div class="mx-auto w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>
                </div>
                <h1 class="mt-5 text-2xl font-bold text-slate-900">Menunggu Pembayaran</h1>
                <p class="mt-2 text-slate-500">Pesanan akan diproses setelah pembayaran kami terima.</p>
            @else
                <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </div>
                <h1 class="mt-5 text-2xl font-bold text-slate-900">Pembayaran Tidak Berhasil</h1>
                <p class="mt-2 text-slate-500">Pembayaran dibatalkan atau kedaluwarsa. Silakan buat pesanan lagi.</p>
            @endif

            {{-- Ringkasan --}}
            <div class="mt-8 text-left rounded-xl bg-slate-50 p-5 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">No. Pesanan</span>
                    <span class="font-semibold text-slate-900">{{ $noPesanan }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Metode</span>
                    <span class="font-semibold text-slate-900">{{ $metode }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    @php
                        $label = match (true) {
                            in_array($status, ['paid', 'diproses']) => ['Lunas', 'text-emerald-600'],
                            $status === 'selesai' => ['Selesai', 'text-emerald-600'],
                            $status === 'pending' => ['Belum Lunas', 'text-amber-600'],
                            default => ['Dibatalkan', 'text-red-600'],
                        };
                    @endphp
                    <span class="font-semibold {{ $label[1] }}">{{ $label[0] }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 pt-3">
                    <span class="font-semibold text-slate-900">Total</span>
                    <span class="text-lg font-bold text-slate-900">
                        Rp {{ number_format((int) $total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="mt-8 flex flex-col gap-3">
                <a href="{{ url('/beranda') }}"
                    class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-white font-semibold transition hover:opacity-90"
                    style="background-color: #1F2A44;">
                    Kembali ke Beranda
                </a>

                @if ($status === 'pending')
                    <a href="{{ url()->previous() }}"
                        class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                        Kembali ke Pembayaran
                    </a>
                @endif

                <a href="{{ url('/profil/profilpesanan') }}"
                    class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                    Lihat Pesanan Saya
                </a>
            </div>
        </div>
    </main>

</body>

</html>