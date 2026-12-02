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
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        brand: ['Montserrat', 'sans-serif'],
                    },
                    colors: {
                        navy: { DEFAULT: '#1F2A44', dark: '#141B2E' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
</head>

<body class="bg-[#F5F8FF] text-slate-800">

    <header class="bg-white sticky top-0 z-50 border-b border-slate-100">
        <nav class="max-w-screen-2xl mx-auto px-6 md:px-10 h-20 flex items-center justify-between">
            <a href="{{ url('/beranda') }}" class="flex items-center gap-2 text-2xl font-bold text-slate-900">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai" class="h-12 w-auto">
            </a>

            <ul class="hidden md:flex items-center gap-10 text-slate-700 font-medium">
                <li><a href="{{ url('/beranda') }}" class="hover:text-slate-900">{{ __('nav.home') }}</a></li>
                <li><a href="{{ url('/layanan') }}"
                        class="text-slate-900 border-b-2 border-slate-900 pb-1">{{ __('nav.services') }}</a></li>
                <li><a href="{{ url('/tentangkami') }}" class="hover:text-slate-900">{{ __('nav.about') }}</a></li>
            </ul>

            <div class="flex items-center gap-2">

                <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
                    <button @click="open = !open" type="button" aria-label="{{ __('nav.choose_language') }}"
                        :aria-expanded="open"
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
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button" aria-label="{{ __('nav.notifications') }}"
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
                                {{ __('nav.notifications') }}
                            </div>
                            <div class="px-4 py-4 text-sm text-slate-500 text-center">
                                {{ __('nav.no_notifications') }}
                            </div>
                        </div>
                    </div>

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
                                {{ __('nav.my_profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-50">
                                    {{ __('nav.logout') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ url('/login') }}" class="ml-1 px-5 py-2.5 rounded-md text-white font-semibold transition"
                        style="background-color: #1F2A44;">
                        {{ __('nav.login') }}
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- ================= KONTEN ================= --}}
    <main class="max-w-screen-2xl mx-auto px-6 md:px-10 py-10">

        @php
            // Permak = langsung ke form. Selain itu (Kustom) = tampil pop up dulu.
            $isPermak = strtolower($layanan->kategori ?? 'permak') === 'permak';
            $isResleting = str_contains(strtolower($layanan->nama_layanan ?? ''), 'resleting');
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_420px] gap-8 items-stretch">
            <div class="relative rounded-2xl overflow-hidden shadow-sm min-h-[320px]">
                <img src="{{ asset('storage/' . $layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}"
                    class="absolute inset-0 w-full h-full object-cover">

                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent p-6">
                    <span
                        class="inline-block bg-white/90 text-slate-900 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                        {{ $layanan->kategori ?? 'Permak' }}
                    </span>
                    <h1 class="text-white text-3xl font-bold font-brand">{{ $layanan->nama_layanan }}</h1>
                    <div class="flex items-center gap-2 mt-1 text-white/90 text-sm">
                        @if ($jumlahUlasan > 0)
                            @php $bulat = (int) round($ratingRata); @endphp
                            <div class="flex text-yellow-400">
                                {{ str_repeat('★', $bulat) }}<span
                                    class="text-white/40">{{ str_repeat('★', 5 - $bulat) }}</span>
                            </div>
                            <span>{{ number_format($ratingRata, 1) }} ({{ $jumlahUlasan }} ulasan)</span>
                        @else
                            <span>Belum ada ulasan</span>
                        @endif
                    </div>
                </div>
            </div>

            <aside x-data="{
                open: false,
                loginOpen: false,
                zipOpen: false,
                loggedIn: {{ auth()->check() ? 'true' : 'false' }},
                sumber: '',
                ukur: '',
                zip: '',
                base: '{{ route('pesanan.create') }}',
                id: '{{ $layanan->id }}',
                isPermak: {{ $isPermak ? 'true' : 'false' }},
                isResleting: {{ $isResleting ? 'true' : 'false' }},
                pesan() {
                    if (!this.loggedIn) { this.loginOpen = true; return; }
                    if (this.isResleting) { this.zipOpen = true; return; }
                    if (this.isPermak) { window.location = this.base + '?layanan=' + this.id; return; }
                    this.open = true;
                },
                lanjutZip() {
                    if (!this.zip) return;
                    window.location = this.base + '?layanan=' + this.id + '&sumber_resleting=' + this.zip;
                },
                lanjut() {
                    if (!this.sumber || !this.ukur) return;
                    const q = new URLSearchParams({ layanan: this.id, sumber_kain: this.sumber, metode_ukur: this.ukur });
                    window.location = this.base + '?' + q.toString();
                }
            }" @keydown.escape.window="open = false; loginOpen = false; zipOpen = false">

                <p class="text-sm text-slate-500 mb-3">
                    <a href="{{ url('/layanan') }}" class="hover:underline">Layanan</a> /
                    <span class="text-slate-900 font-medium">{{ $layanan->nama_layanan }}</span>
                </p>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-7">
                    <h2 class="text-xl font-bold text-slate-900 font-brand mb-5">Ringkasan Pesanan</h2>

                    <ul class="space-y-4 mb-6">
                        <li class="flex items-center gap-3 text-slate-700 text-sm">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.5" />
                                <path stroke-width="1.5" stroke-linecap="round" d="M12 7v5l3 2" />
                            </svg>
                            Estimasi: {{ $layanan->estimasi_waktu }}
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-sm">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="1.5" stroke-linejoin="round"
                                    d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z" />
                            </svg>
                            Garansi: {{ $layanan->garansi ?? '3 hari' }}
                        </li>
                        <li class="flex items-center gap-3 text-slate-700 text-sm">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-width="1.5" stroke-linejoin="round" d="M3 7h11v8H3zM14 10h4l3 3v2h-7z" />
                                <circle cx="7" cy="17" r="1.5" stroke-width="1.5" />
                                <circle cx="17" cy="17" r="1.5" stroke-width="1.5" />
                            </svg>
                            Layanan antar jemput tersedia
                        </li>
                    </ul>

                    <div class="flex items-center justify-between mb-5">
                        <span class="font-semibold text-slate-900">Harga Mulai</span>
                        <span class="text-xl font-bold text-slate-900 font-brand">
                            Rp {{ number_format((float) preg_replace('/[^0-9]/', '', $layanan->harga), 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="button" @click="pesan()"
                        class="block text-center w-full py-3 rounded text-white font-semibold transition hover:opacity-90"
                        style="background-color: #1F2A44;">
                        Pesan Layanan
                    </button>
                </div>

                <div x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4"
                    @click.self="open = false">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6" x-transition>
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-bold text-slate-900 font-brand">Atur pesanan kustom</h3>
                            <button type="button" @click="open = false"
                                class="text-slate-400 hover:text-slate-700 text-2xl leading-none"
                                aria-label="Tutup">&times;</button>
                        </div>

                        <p class="text-sm font-semibold text-slate-900 mb-2">Kain dari siapa?</p>
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <button type="button" @click="sumber = 'pelanggan'"
                                :class="sumber === 'pelanggan' ? 'border-[#1F2A44] bg-[#EEF2FB]' : 'border-slate-200'"
                                class="border rounded-xl p-3 text-sm text-left transition">
                                <span class="block font-semibold text-slate-900">Dari saya</span>
                                <span class="text-xs text-slate-500">Kain dibawa sendiri</span>
                            </button>
                            <button type="button" @click="sumber = 'penjahit'"
                                :class="sumber === 'penjahit' ? 'border-[#1F2A44] bg-[#EEF2FB]' : 'border-slate-200'"
                                class="border rounded-xl p-3 text-sm text-left transition">
                                <span class="block font-semibold text-slate-900">Dari penjahit</span>
                                <span class="text-xs text-slate-500">Harga kain ditambah</span>
                            </button>
                        </div>

                        <p class="text-sm font-semibold text-slate-900 mb-2">Cara pengukuran?</p>
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <button type="button" @click="ukur = 'ukur_sendiri'"
                                :class="ukur === 'ukur_sendiri' ? 'border-[#1F2A44] bg-[#EEF2FB]' : 'border-slate-200'"
                                class="border rounded-xl p-3 text-sm text-left transition">
                                <span class="block font-semibold text-slate-900">Ukur sendiri</span>
                                <span class="text-xs text-slate-500">Isi ukuran di form</span>
                            </button>
                            <button type="button" @click="ukur = 'sampel'"
                                :class="ukur === 'sampel' ? 'border-[#1F2A44] bg-[#EEF2FB]' : 'border-slate-200'"
                                class="border rounded-xl p-3 text-sm text-left transition">
                                <span class="block font-semibold text-slate-900">Kirim sampel baju</span>
                                <span class="text-xs text-slate-500">Diukur dari baju contoh</span>
                            </button>
                        </div>

                        <button type="button" @click="lanjut()" :disabled="!sumber || !ukur"
                            :class="(!sumber || !ukur) ? 'opacity-40 cursor-not-allowed' : 'hover:opacity-90'"
                            class="w-full py-3 rounded text-white font-semibold transition"
                            style="background-color: #1F2A44;">
                            Lanjut ke form
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Tentang Layanan --}}
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 mt-10">
            <h2 class="text-xl font-bold text-slate-900 font-brand mb-4">Tentang Layanan</h2>
            <p class="text-slate-600 leading-relaxed">
                {{ $layanan->deskripsi ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.' }}
            </p>
        </section>

        {{-- Ulasan Pelanggan --}}
        <section class="mt-14 max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold text-slate-900 font-brand text-center mb-8">Ulasan Pelanggan</h2>

            <div class="space-y-5">
                @forelse ($ulasan as $u)
                    @php $nama = $u->user->name ?? 'Pengguna'; @endphp
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center gap-3">
                                @if (!empty($u->user->foto))
                                    <img src="{{ asset('storage/' . $u->user->foto) }}" alt="{{ $nama }}"
                                        class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div
                                        class="w-9 h-9 rounded-full bg-navy text-white flex items-center justify-center font-semibold text-sm flex-shrink-0">
                                        {{ strtoupper(substr($nama, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <span class="block font-semibold text-slate-900">{{ $nama }}</span>
                                    <span
                                        class="block text-xs text-slate-400">{{ $u->waktu?->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <span class="text-xs font-medium text-[#1F2A44] bg-[#EEF2FB] px-3 py-1 rounded-full">
                                {{ $layanan->nama_layanan }}
                            </span>
                        </div>
                        <div class="text-yellow-400 mb-2">
                            {{ str_repeat('★', $u->rating) }}<span
                                class="text-slate-300">{{ str_repeat('★', 5 - $u->rating) }}</span>
                        </div>
                        <p class="text-sm text-slate-600">{{ $u->isi_ulasan }}</p>
                    </div>
                @empty
                    <p class="text-center text-slate-500">Belum ada ulasan untuk layanan ini.</p>
                @endforelse
            </div>
        </section>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="text-slate-300" style="background-color: #1F2A44;">
        <div class="max-w-7xl mx-auto px-6 md:px-10 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <a href="{{ url('/beranda') }}"
                    class="flex items-center gap-2 text-xl font-bold text-white font-brand mb-4">
                    <img src="{{ asset('images/logofooter.svg') }}" alt="JahitSantai" class="h-10 w-10">
                    JahitSantai
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    Solusi jahit dan permak modern yang menghargai waktu dan kualitas Anda. Kami hadir membawa
                    kemudahan tailoring ke depan pintu rumah Anda.
                </p>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm tracking-wide mb-4">LAYANAN KAMI</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ url('/layanan') }}" class="hover:text-white">Permak Pakaian</a></li>
                    <li><a href="{{ url('/layanan') }}" class="hover:text-white">Kustom</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm tracking-wide mb-4">BANTUAN</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-white">FAQ</a></li>
                    <li><a href="#" class="hover:text-white">Cara Mengukur</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm tracking-wide mb-4">HUBUNGI KAMI</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.5" d="M3 6h18v12H3z" />
                            <path stroke-width="1.5" d="M3 7l9 6 9-6" />
                        </svg>
                        halo@jahitsantai.com
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.5" d="M4 5c0 8 7 15 15 15l3-4-6-3-2 2c-2-1-4-3-5-5l2-2-3-6z" />
                        </svg>
                        +62 812 3456 7890
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.5" d="M12 21s7-6.5 7-11a7 7 0 10-14 0c0 4.5 7 11 7 11z" />
                            <circle cx="12" cy="10" r="2.3" stroke-width="1.5" />
                        </svg>
                        Malang, Indonesia
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 py-5 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} JahitSantai. Solusi Jahit & Permak Modern.
        </div>
    </footer>
    @include('chat.tombol')
</body>

</html>