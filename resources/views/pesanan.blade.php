<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JahitSantai</title>
    <style>
        [x-cloak] {
            display: none !important
        }

        body {
            zoom: 0.8;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Alpine cukup SATU. Bootstrap dihapus karena bentrok dengan Tailwind. --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
</head>

<body class="bg-[#F5F8FF] text-slate-800">

    {{-- ================= NAVBAR ================= --}}
    <header class="bg-white sticky top-0 z-50 border-b border-slate-100">
        <nav class="max-w-screen-2xl mx-auto px-6 md:px-10 h-20 flex items-center justify-between">
            <a href="{{ url('/beranda') }}"
                class="flex items-center gap-2 text-2xl font-bold text-slate-900 font-brand">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai" class="h-12 w-auto">
            </a>

            <ul class="hidden md:flex items-center gap-10 text-slate-700 font-medium">
                <li><a href="{{ url('/berandablmlogin') }}" class="hover:text-slate-900">{{ __('nav.home') }}</a></li>
                <li><a href="{{ url('/layananblmlogin') }}"
                        class="text-slate-900 border-b-2 border-slate-900 pb-1">{{ __('nav.services') }}</a></li>
                <li><a href="{{ url('/tentangblmlogin') }}" class="hover:text-slate-900">{{ __('nav.about') }}</a></li>
            </ul>

            <div class="flex items-center gap-2">
                {{-- ============ DROPDOWN BAHASA (ID / EN) ============ --}}
                <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
                    <button @click="open = !open" type="button" aria-label="Pilih bahasa" :aria-expanded="open"
                        class="flex items-center justify-center h-10 w-10 rounded-full text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path
                                d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-lg border border-slate-100 py-1 z-50">
                        @foreach (['id' => 'Indonesia', 'en' => 'English'] as $kode => $nama)
                            <a href="{{ route('lang.switch', $kode) }}"
                                class="flex items-center justify-between px-4 py-2 text-sm hover:bg-slate-50 {{ app()->getLocale() === $kode ? 'text-slate-900 font-semibold' : 'text-slate-600' }}">
                                <span>{{ $nama }}</span>
                                @if (app()->getLocale() === $kode)
                                    <svg class="h-4 w-4 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12l5 5 9-10" />
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
                @auth
                    {{-- ============ MENU NOTIFIKASI ============ --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button" aria-label="Notifikasi"
                            class="flex items-center justify-center h-10 w-10 rounded-full text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                            <svg class="h-5 w-5 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-lg border border-slate-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-slate-100 font-semibold text-sm text-slate-900">
                                Notifikasi
                            </div>
                            <div class="px-4 py-4 text-sm text-slate-500 text-center">
                                Belum ada notifikasi.
                            </div>
                        </div>
                    </div>

                    {{-- ============ DROPDOWN AKUN ============ --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button"
                            class="flex items-center justify-center h-10 w-10 rounded-full overflow-hidden bg-navy text-white font-semibold text-sm">
                            @if (!empty(auth()->user()->foto))
                                <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->name }}"
                                    class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profil.show') }}"
                                class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                Profil Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ url('/login') }}" class="px-5 py-2.5 rounded-md text-white font-semibold transition"
                        style="background-color: #1F2A44;">
                        {{ __('nav.login') }}
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- ===================== KONTEN ===================== --}}
    <main class="max-w-7xl mx-auto px-6 md:px-10 py-12">

        @php
            $fieldAtas = [
                'lingkar_dada' => 'Lingkar dada',
                'lebar_dada' => 'Lebar dada',
                'panjang_dada' => 'Panjang dada',
                'lebar_punggung' => 'Lebar punggung',
                'panjang_punggung' => 'Panjang punggung',
                'lebar_bahu' => 'Lebar bahu',
                'lingkar_pinggang' => 'Lingkar pinggang',
                'lingkar_siku' => 'Lingkar siku',
                'lingkar_lengan' => 'Lingkar pergelangan',
                'panjang_siku' => 'Panjang siku',
                'panjang_lengan' => 'Panjang pergelangan',
                'panjang_baju' => 'Panjang baju',
            ];

            $fieldBawah = [
                'lingkar_panggul1' => 'Lingkar panggul 1',
                'lingkar_panggul2' => 'Lingkar panggul 2',
                'ban' => 'Ban',
                'panggul1' => 'Panggul 1',
                'panggul2' => 'Panggul 2',
                'panjang_rok' => 'Panjang rok',
            ];

            $tipe = $layanan->tipe_ukuran;

            $tampil = [];
            if (in_array($tipe, ['atas', 'keduanya'])) {
                $tampil += $fieldAtas;
            }
            if ($tipe === 'bawah') {
                $tampil['lingkar_pinggang'] = 'Lingkar pinggang';
            }
            if (in_array($tipe, ['bawah', 'keduanya'])) {
                $tampil += $fieldBawah;
            }

            $inputClass = 'w-full px-4 py-2.5 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition';

            $harga = (int) preg_replace('/[^0-9]/', '', $layanan->harga ?? '30000');

            // Semua layanan: kirim form -> menunggu konfirmasi penjahit (harga diisi penjahit)
            $isPermak = strtolower($layanan->kategori ?? 'permak') === 'permak';
            $isResleting = str_contains(strtolower($layanan->nama_layanan ?? ''), 'resleting');
            $sumberResleting = request('sumber_resleting', old('sumber_resleting', 'penjahit')); // penjahit | pelanggan
            $sumberKain = request('sumber_kain', old('sumber_kain', 'pelanggan')); // pelanggan | penjahit
            $metodeUkur = request('metode_ukur', old('metode_ukur', 'ukur_sendiri')); // ukur_sendiri | sampel
            $tampilUkuran = $metodeUkur === 'ukur_sendiri';

            // Tempel link YouTube tutorial mengukur di sini (link biasa / youtu.be / embed boleh)
            $videoUkurUrl = 'https://youtu.be/MFzoOidChFk?si=8hVe1tt3AK-wqESF';
            $videoUkurId = preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $videoUkurUrl, $m) ? $m[1] : null;

            $ukuranAwal = collect($tampil)->map(fn($label, $key) => old($key))->all();
        @endphp

        <h1 class="text-3xl md:text-4xl font-bold text-slate-900">
            {{ $isPermak ? 'Pesanan Permak' : 'Pesanan Kustom' }}
        </h1>
        <p class="mt-2 text-slate-500">
            {{ $isPermak
    ? 'Upload foto pakaian dan tulis catatan. Penjahit akan membalas dengan total harga.'
    : 'Lengkapi desain dan ukuran. Penjahit akan membalas dengan meter kain dan total harga.' }}
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm p-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SATU objek x-data (bug lama: dua objek tanpa koma) --}}
        <form method="POST" action="{{ route('pesanan.store') }}" enctype="multipart/form-data" class="mt-8" x-data="{
                tipe: '{{ $tipe }}',
                lebarKain: 150,
                u: @js($ukuranAwal),
                preview: null,
                videoOpen: false,
                subtotal: {{ $harga }},
                rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID') },
                n(k) { return parseFloat(this.u[k]) || 0 },

                get kainCm() {
                    let total = 0;

                    if (['atas', 'keduanya'].includes(this.tipe)) {
                        const pb = this.n('panjang_baju');
                        const pl = this.n('panjang_lengan');
                        const ld = this.n('lingkar_dada');
                        if (!pb || !ld) return 0;
                        let atas = (pb + pl + 15) * (115 / this.lebarKain);
                        if (ld > 100) atas += Math.ceil((ld - 100) / 10) * 10;
                        total += atas;
                    }

                    if (['bawah', 'keduanya'].includes(this.tipe)) {
                        const pr = this.n('panjang_rok');
                        const pg = Math.max(this.n('lingkar_panggul1'), this.n('lingkar_panggul2'));
                        if (!pr || !pg) return 0;
                        const panel = (pg + 10) <= this.lebarKain ? 1 : 2;
                        total += panel * (pr + 15);
                    }

                    return total * 1.1;
                },

                get kainMeter() {
                    return this.kainCm ? Math.ceil(this.kainCm / 25) * 25 / 100 : null;
                },

                pilihFile(e) {
                    const f = e.target.files[0];
                    this.preview = f ? URL.createObjectURL(f) : null;
                }
            }">
            @csrf
            <input type="hidden" name="layanan_id" value="{{ $layanan->id ?? '' }}">
            @unless ($isPermak)
                <input type="hidden" name="perkiraan_kain" :value="kainMeter">
                <input type="hidden" name="sumber_kain" value="{{ $sumberKain }}">
                <input type="hidden" name="metode_ukur" value="{{ $metodeUkur }}">
            @endunless
            @if ($isResleting)
                <input type="hidden" name="sumber_resleting" value="{{ $sumberResleting }}">
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                {{-- ================= KOLOM KIRI ================= --}}
                <div class="space-y-6">

                    @if ($isPermak)
                        {{-- ============ DETAIL PERMAK ============ --}}
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-navy text-white text-sm font-semibold flex items-center justify-center">1</span>
                                <h2 class="text-lg font-bold text-slate-900">Detail Permak</h2>
                            </div>

                            @if ($isResleting)
                                <div class="mb-4">
                                    <span class="px-3 py-1 rounded-full bg-[#EEF2FB] text-navy text-sm font-medium">
                                        Resleting: {{ $sumberResleting === 'pelanggan' ? 'Bawa sendiri' : 'Dari penjahit' }}
                                    </span>
                                    <p class="mt-2 text-xs text-slate-500">
                                        Ingin mengubah? Kembali ke
                                        <a href="{{ url('/layanan') }}" class="underline">halaman layanan</a>.
                                    </p>
                                </div>
                            @endif

                            <label class="block text-sm text-slate-600 mb-1.5">Foto pakaian yang akan dipermak</label>
                            <input type="file" name="foto_permak" accept="image/*" required @change="pilihFile($event)"
                                class="{{ $inputClass }} file:mr-3 file:rounded file:border-0 file:bg-navy file:text-white file:px-3 file:py-1.5 file:text-sm">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau foto"
                                    class="mt-3 max-h-56 rounded-lg border border-slate-200">
                            </template>

                            <div class="mt-4">
                                <label class="block text-sm text-slate-600 mb-1.5">Catatan permak</label>
                                <textarea name="catatan" rows="4"
                                    placeholder="Contoh: ganti resleting belakang rok, panjang 20 cm"
                                    class="{{ $inputClass }} resize-none">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    @else
                        {{-- PILIHAN DARI POP UP --}}
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                            <h2 class="text-lg font-bold text-slate-900 mb-3">Pilihan Anda</h2>
                            <div class="flex flex-wrap gap-2 text-sm">
                                <span class="px-3 py-1 rounded-full bg-[#EEF2FB] text-navy font-medium">
                                    Kain: {{ $sumberKain === 'penjahit' ? 'Dari penjahit' : 'Dari pelanggan' }}
                                </span>
                                <span class="px-3 py-1 rounded-full bg-[#EEF2FB] text-navy font-medium">
                                    Ukuran: {{ $metodeUkur === 'sampel' ? 'Kirim sampel baju' : 'Ukur sendiri' }}
                                </span>
                            </div>
                            <p class="mt-3 text-xs text-slate-500">
                                Ingin mengubah pilihan? Kembali ke
                                <a href="{{ url('/layanan') }}" class="underline">halaman layanan</a>.
                            </p>
                        </div>

                        {{-- DESAIN --}}
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                            <h2 class="text-lg font-bold text-slate-900 mb-4">Desain yang Diinginkan</h2>

                            <label class="block text-sm text-slate-600 mb-1.5">Upload gambar desain / referensi</label>
                            <input type="file" name="desain" accept="image/*" @change="pilihFile($event)"
                                class="{{ $inputClass }} file:mr-3 file:rounded file:border-0 file:bg-navy file:text-white file:px-3 file:py-1.5 file:text-sm">
                            <template x-if="preview">
                                <img :src="preview" alt="Pratinjau desain"
                                    class="mt-3 max-h-56 rounded-lg border border-slate-200">
                            </template>

                            <div class="mt-4">
                                <label class="block text-sm text-slate-600 mb-1.5">Catatan warna</label>
                                <input type="text" name="catatan_warna" value="{{ old('catatan_warna') }}"
                                    placeholder="Contoh: navy, atau mirip warna di gambar" class="{{ $inputClass }}">
                            </div>
                        </div>

                        {{-- UKURAN TUBUH (hanya Kustom) --}}
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-navy text-white text-sm font-semibold flex items-center justify-center">1</span>
                                <h2 class="text-lg font-bold text-slate-900">Ukuran Tubuh</h2>
                            </div>

                            @if ($tampilUkuran)
                                @if ($videoUkurId)
                                    <div class="mb-5 rounded-xl border border-slate-200 overflow-hidden">
                                        <button type="button" @click="videoOpen = !videoOpen"
                                            class="w-full flex items-center justify-between gap-3 px-4 py-3 text-sm font-medium text-slate-800 hover:bg-slate-50">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8ZM10 15V9l5 3-5 3Z" />
                                                </svg>
                                                Lihat video cara mengukur badan
                                            </span>
                                            <svg class="w-4 h-4 text-slate-500 transition"
                                                :class="videoOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>

                                        {{-- iframe baru dimuat saat dibuka, supaya halaman tidak berat --}}
                                        <div x-show="videoOpen" x-cloak class="border-t border-slate-200">
                                            <template x-if="videoOpen">
                                                <div class="aspect-video w-full bg-black">
                                                    <iframe class="w-full h-full"
                                                        src="https://www.youtube-nocookie.com/embed/{{ $videoUkurId }}"
                                                        title="Tutorial cara mengukur badan" loading="lazy"
                                                        allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"
                                                        allowfullscreen
                                                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                @endif

                                <div class="grid grid-cols-2 gap-4">
                                    @foreach ($tampil as $name => $label)
                                        <div>
                                            <label class="block text-sm text-slate-600 mb-1.5">{{ $label }} (cm)</label>
                                            <input type="number" step="0.1" name="{{ $name }}"
                                                x-model.number="u.{{ $name }}" placeholder="Masukkan ukuran"
                                                class="{{ $inputClass }}">
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-lg bg-[#EEF2FB] text-slate-700 text-sm p-4">
                                    Anda memilih <b>kirim sampel baju</b>. Antar baju yang pas di badan ke penjahit,
                                    nanti penjahit yang mengukur dari sampel tersebut.
                                </div>
                            @endif

                            {{-- Perkiraan kain, hanya sebagai gambaran --}}
                            <template x-if="kainMeter">
                                <div
                                    class="mt-4 rounded-lg border border-dashed border-slate-300 p-4 text-sm text-slate-600">
                                    Perkiraan kain:
                                    <b class="text-slate-900" x-text="kainMeter.toString().replace('.', ',') + ' m'"></b>
                                    <p class="text-xs text-slate-400 mt-1">Hanya perkiraan. Meter resmi ditentukan
                                        penjahit.</p>
                                </div>
                            </template>

                            <div class="mt-4">
                                <label class="block text-sm text-slate-600 mb-1.5">Catatan untuk penjahit</label>
                                <textarea name="catatan" rows="3" placeholder="Tulis catatan untuk penjahit"
                                    class="{{ $inputClass }} resize-none">{{ old('catatan') }}</textarea>
                            </div>

                            @if ($tampilUkuran)
                                <label class="mt-4 flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="simpan_ukuran" value="1"
                                        class="w-4 h-4 rounded border-slate-300 text-navy focus:ring-navy/30">
                                    Simpan ukuran
                                </label>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- ================= KOLOM KANAN ================= --}}
                <div class="space-y-6">

                    {{-- ISI DATA --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span
                                class="w-7 h-7 rounded-full bg-navy text-white text-sm font-semibold flex items-center justify-center">2</span>
                            <h2 class="text-lg font-bold text-slate-900">Isi Data</h2>
                        </div>

                        <div>
                            <label class="block text-sm text-slate-600 mb-1.5">Nama penerima</label>
                            <input type="text" name="nama_penerima"
                                value="{{ old('nama_penerima', auth()->user()->name ?? '') }}"
                                placeholder="Masukkan nama" class="{{ $inputClass }}">
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm text-slate-600 mb-1.5">No. Telp</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxx"
                                class="{{ $inputClass }}">
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm text-slate-600 mb-1.5">Alamat</label>
                            <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap"
                                class="{{ $inputClass }} resize-none">{{ old('alamat') }}</textarea>
                        </div>
                    </div>

                    {{-- RINGKASAN PESANAN --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                        <h2 class="text-lg font-bold text-slate-900 mb-4">Ringkasan Pesanan</h2>

                        <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                            <img src="{{ $layanan->gambar ? asset('storage/' . $layanan->gambar) : asset('images/gambaratas.png') }}"
                                alt="{{ $layanan->nama_layanan ?? 'Permak Rok' }}"
                                class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                            <div class="flex-1">
                                <p class="font-semibold text-slate-900">{{ $layanan->nama_layanan ?? 'Permak Rok' }}</p>
                                <p class="text-sm text-slate-400">1 item</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <span class="font-bold text-slate-900">Harga jasa mulai dari</span>
                            <span class="text-xl font-bold text-slate-900" x-text="rp(subtotal)"></span>
                        </div>

                        <p class="mt-3 text-xs text-slate-500 leading-relaxed">
                            Total harga final akan dikirim penjahit lewat chat dan halaman pesanan.
                            Anda baru membayar setelah menyetujuinya.
                        </p>
                        <p class="mt-2 text-xs text-slate-400">
                            Biaya pengantaran dihitung terpisah saat pesanan selesai.
                        </p>

                        <button type="submit"
                            class="mt-5 w-full flex items-center justify-center gap-2 py-3.5 rounded-xl text-white font-semibold transition hover:opacity-90"
                            style="background-color: #1F2A44;">
                            Kirim pesanan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </main>
</body>

</html>