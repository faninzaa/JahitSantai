<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JahitSantai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            DEFAULT: '#1F2A44',
                            dark: '#141B2E',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
</head>

<body class="text-slate-800">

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

    {{-- ===================== HERO / JUDUL ===================== --}}
    <section class="py-16 text-center">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10">
            <div class="max-w-2xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold text-[#1F2A44]">Eksplor Layanan Jahit</h1>
                <p class="mt-4 text-slate-500">
                    Temukan layanan jahit, permak, dan busana custom sesuai kebutuhan Anda.
                </p>

                {{-- Search bar --}}
                <form method="GET" action="{{ url('/layanan') }}" class="mt-8">
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari layanan"
                            class="w-full pl-12 pr-4 py-3.5 rounded-lg border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition">
                    </div>
                </form>

                {{-- Filter pills --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                    @php
                        $kategori = [
                            'Semua' => __('layanan.kategori_semua'),
                            'Permak' => __('layanan.kategori_permak'),
                            'Kustom Desain' => __('layanan.kategori_custom_desain'),
                        ];
                        $aktif = request('kategori', 'Semua');
                    @endphp

                    @foreach ($kategori as $nilai => $label)
                                <a href="{{ url('/layanan') }}?kategori={{ urlencode($nilai) }}"
                                    class="px-5 py-2 rounded-full text-sm font-medium border transition
                          {{ $aktif === $nilai ? 'bg-navy text-white border-navy' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                                    {{ $label }}
                                </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== GRID LAYANAN ===================== --}}
    <section class="pb-20">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($items as $item)
                    <div class="card bg-white rounded-2xl border border-black/10 shadow-sm p-3 flex flex-col">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_layanan }}"
                            class="w-full h-48 object-cover rounded-xl">

                        <div class="pt-5 px-2 pb-2 flex flex-col flex-1">
                            <span
                                class="self-start text-xs font-medium bg-indigo-100 text-indigo-600 px-2.5 py-1 rounded-full">
                                {{ $item->kategori }}
                            </span>

                            <h3 class="mt-3 text-lg font-bold text-slate-900 line-clamp-2 min-h-[3.5rem]">
                                {{ $item->nama_layanan }}
                            </h3>

                            <p class="mt-1 mb-4 text-sm text-slate-500 leading-relaxed line-clamp-2">
                                {{ $item->deskripsi }}
                            </p>

                            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-slate-400">Mulai dari</p>
                                    <p class="font-bold text-slate-900">Rp
                                        {{ number_format((float) preg_replace('/[^0-9]/', '', $item->harga), 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ url('/layanan/' . $item->id) }}"
                                    class="flex items-center gap-1 text-sm font-semibold text-navy hover:underline">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-center col-span-4">Layanan tidak ditemukan.</p>
                @endforelse
            </div>

            {{-- Pagination asli dari Laravel --}}
            {{ $items->onEachSide(2)->links('vendor.pagination.circle') }}

        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-slate-900 text-slate-300">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10 py-16 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <h3 class="text-white text-xl font-bold">JahitSantai</h3>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    Solusi jahit dan permak modern yang menghargai waktu dan kualitas Anda. Kami hadir membawa kemudahan
                    tailoring ke depan pintu rumah Anda.
                </p>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">Layanan Kami</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-white">Permak Pakaian</a></li>
                    <li><a href="#" class="hover:text-white">Jahit Baru</a></li>
                    <li><a href="#" class="hover:text-white">Custom Desain</a></li>
                    <li><a href="#" class="hover:text-white">Ukur di Rumah</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">Bantuan</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-white">FAQ</a></li>
                    <li><a href="#" class="hover:text-white">Cara Mengukur</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">Hubungi Kami</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li>halo@jahitsantai.com</li>
                    <li>+62 812 3456 7890</li>
                    <li>Malang, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 py-6 text-center text-sm text-slate-500">
            © {{ date('Y') }} JahitSantai. Solusi Jahit & Permak Modern.
        </div>
    </footer>
    @include('chat.tombol')
</body>

</html>