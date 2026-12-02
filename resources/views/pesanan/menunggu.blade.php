<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Konfirmasi - JahitSantai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] }, colors: { navy: { DEFAULT: '#1F2A44' } } } }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-[#F5F8FF] text-slate-800">
    <main class="max-w-xl mx-auto px-6 py-14">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 text-center">

            <div class="mx-auto w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-bold text-slate-900">Menunggu Konfirmasi</h1>
            <p class="mt-2 text-slate-500">
                Pesanan kamu sudah terkirim. Penjahit akan menghitung meter kain dan total harga,
                lalu mengabari lewat chat dan halaman pesanan. Kamu baru membayar setelah menyetujuinya.
            </p>

            <div class="mt-8 text-left rounded-xl bg-slate-50 p-5 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">No. Pesanan</span>
                    <span class="font-semibold text-slate-900">#{{ $pesanan->order_id }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Layanan</span>
                    <span class="font-semibold text-slate-900">{{ $pesanan->layanan->nama_layanan ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="font-semibold text-amber-600">Menunggu Konfirmasi</span>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-3">
                <a href="{{ url('/profil/profilpesanan') }}"
                    class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-white font-semibold transition hover:opacity-90"
                    style="background-color: #1F2A44;">
                    Lihat Riwayat Pesanan
                </a>
                <a href="{{ route('chat.pesanan', $pesanan->id) }}"
                    class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                    Chat Penjahit
                </a>
                <a href="{{ url('/beranda') }}"
                    class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    @include('chat.tombol')
</body>

</html>