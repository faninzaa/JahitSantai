@php $admin = ($sebagai ?? 'user') === 'admin'; @endphp
<div class="flex flex-col h-full bg-[#F5F8FF]">

    {{-- Header --}}
    <div class="flex items-center gap-3 px-5 py-3 bg-white border-b border-slate-200">
        @unless($admin)
            <a href="javascript:history.back()" class="text-slate-500 text-xl leading-none">&larr;</a>
        @endunless
        <div class="w-11 h-11 rounded-full bg-[#1E2A4A] text-white flex items-center justify-center text-base font-semibold">
            {{ $admin ? strtoupper(substr($percakapan->user->name ?? 'U', 0, 1)) : 'PJ' }}
        </div>
        <div class="flex-1">
            <div class="text-base font-semibold text-[#1E2A4A]">
                {{ $admin ? ($percakapan->user->name ?? 'Pelanggan') : 'Penjahit JahitSantai' }}
            </div>
            <div class="text-xs text-slate-500 flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span> Online
            </div>
        </div>
    </div>

    {{-- Banner pesanan (hanya chat per pesanan) --}}
    @if($percakapan->pesanan)
        <div class="px-5 py-2 bg-[#EEF2FF] border-b border-slate-200 text-sm flex items-center justify-between">
            <span class="text-slate-700">
                Pesanan <b>#{{ $percakapan->pesanan->order_id }}</b>
                @if(optional($percakapan->pesanan->layanan)->nama_layanan)
                    &middot; {{ $percakapan->pesanan->layanan->nama_layanan }}
                @endif
            </span>
            <span class="px-2.5 py-0.5 rounded-full bg-white border text-xs text-slate-600">
                {{ ucfirst(str_replace('_', ' ', $percakapan->pesanan->status)) }}
            </span>
        </div>
    @endif

    {{-- Daftar pesan --}}
    <div id="daftar" class="flex-1 overflow-y-auto px-6 py-4 space-y-3"></div>

    {{-- Input --}}
    @if($percakapan->bisaDibalas())
        <div class="p-4">
            <div class="flex items-center gap-3 bg-[#F0F4FF] border border-slate-300 rounded-xl px-4 py-3">
                <button type="button" title="Lampirkan (segera hadir)" class="text-slate-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11l-8.5 8.5a5 5 0 01-7-7L14 4a3.5 3.5 0 015 5l-8.5 8.5a2 2 0 01-3-3L15 7"/></svg>
                </button>
                <input id="isi" type="text" maxlength="2000" placeholder="Ketik pesan..."
                       class="flex-1 bg-transparent outline-none text-[15px]">
                <button id="kirim" type="button" class="text-[#1E2A4A]" aria-label="Kirim">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </button>
            </div>
        </div>
    @else
        <div class="p-3 bg-slate-100 text-center text-sm text-slate-500">
            Chat ini sudah ditutup (hanya bisa dibaca).
        </div>
    @endif
</div>

<script>
(function () {
    const URL_AMBIL = @json(route('chat.ambil', $percakapan));
    const URL_KIRIM = @json(route('chat.kirim', $percakapan));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const daftar = document.getElementById('daftar');
    let terakhir = 0;
    let tanggalTerakhir = null;

    function labelTanggal(t) {
        // 'en-CA' menghasilkan format YYYY-MM-DD dengan zona waktu lokal (bukan UTC)
        const hariIni = new Date().toLocaleDateString('en-CA');
        if (t === hariIni) return 'Hari Ini';
        return new Date(t + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    function tambah(p) {
        if (p.tanggal !== tanggalTerakhir) {
            tanggalTerakhir = p.tanggal;
            const chip = document.createElement('div');
            chip.className = 'flex justify-center';
            const s = document.createElement('span');
            s.className = 'text-[12px] bg-white border border-slate-200 rounded-full px-3 py-1 text-slate-600';
            s.textContent = labelTanggal(p.tanggal);
            chip.append(s);
            daftar.append(chip);
        }

        const baris = document.createElement('div');
        baris.className = 'flex ' + (p.saya ? 'justify-end' : 'justify-start');

        const g = document.createElement('div');
        g.className = 'max-w-[60%] px-4 py-2 text-[15px] rounded-xl ' +
            (p.saya ? 'bg-[#1E2A4A] text-white rounded-tr-none'
                    : 'bg-white border border-slate-200 text-slate-800 rounded-tl-none');

        const isi = document.createElement('div');
        isi.style.whiteSpace = 'pre-wrap';
        isi.textContent = p.isi;           // aman dari XSS

        const jam = document.createElement('div');
        jam.className = 'text-[11px] opacity-60 mt-1 text-right';
        jam.textContent = p.jam;

        g.append(isi, jam);
        baris.append(g);
        daftar.append(baris);
    }

    async function ambil() {
        try {
            const res = await fetch(URL_AMBIL + '?setelah=' + terakhir, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            data.forEach(function (p) { tambah(p); terakhir = p.id; });
            if (data.length) daftar.scrollTop = daftar.scrollHeight;
        } catch (e) { /* abaikan, coba lagi di polling berikutnya */ }
    }

    async function kirim() {
        const input = document.getElementById('isi');
        const teks = input.value.trim();
        if (!teks) return;
        input.value = '';

        try {
            const res = await fetch(URL_KIRIM, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ isi: teks })
            });
            if (!res.ok) throw new Error('gagal');
            ambil();
        } catch (e) {
            input.value = teks;   // kembalikan teks supaya tidak hilang
            alert('Gagal mengirim pesan.');
        }
    }

    document.getElementById('kirim')?.addEventListener('click', kirim);
    document.getElementById('isi')?.addEventListener('keydown', function (e) { if (e.key === 'Enter') kirim(); });
    ambil();
    setInterval(ambil, 4000);
})();
</script>