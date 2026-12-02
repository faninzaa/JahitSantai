<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JahitSantai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>

<body class="bg-white text-slate-800">

    <header class="bg-white sticky top-0 z-50 border-b border-slate-100">
        <nav class="max-w-screen-2xl mx-auto px-6 md:px-10 h-20 flex items-center justify-between">
            <a href="{{ url('/beranda') }}" class="flex items-center gap-2 text-2xl font-bold text-slate-900">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai" class="h-13 w-13">
            </a>

            <ul class="hidden md:flex items-center gap-10 text-slate-700 font-medium">
                <li><a href="{{ url('/beranda') }}"
                        class="text-slate-900 border-b-2 border-slate-900 pb-1">{{ __('nav.home') }}</a></li>
                <li><a href="{{ url('/layanan') }}" class="hover:text-slate-900">{{ __('nav.services') }}</a></li>
                <li><a href="{{ url('#lokasi') }}" class="hover:text-slate-900">{{ __('nav.about') }}</a></li>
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

    {{-- HERO --}}
    <section class="hero-bg" style="--hero-img: url('{{ asset('images/jahit.jpeg') }}');">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10 py-40 md:py-47">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:[font-size: 50px] font-bold text-white leading-tight">
                    {{ __('beranda.hero_title') }}
                </h1>
                <p class="mt-6 text-lg text-slate-200 max-w-xl">
                    {{ __('beranda.hero_desc') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ url('/layanan') }}"
                        class="px-6 py-3.5 border border-white/70 text-white font-semibold hover:bg-white/10 transition">
                        {{ __('beranda.hero_btn_order') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN UNGGULAN --}}
    <section class="py-20">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900">{{ __('beranda.services_title') }}</h2>
                <p class="mt-4 text-slate-500">{{ __('beranda.services_subtitle') }}</p>
            </div>

            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($layananUnggulan as $item)
                    <a href="{{ url('/layanan/' . $item->id) }}"
                        class="card-img block relative rounded-xl h-80 flex flex-col justify-end p-6 overflow-hidden hover:-translate-y-1 transition cursor-pointer"
                        style="--card-img: url('{{ asset('storage/' . $item->gambar) }}');">
                        @if ($item->rating_avg)
                            <div class="text-amber-400 text-sm mb-1">
                                ★ {{ number_format($item->rating_avg, 1) }}
                                <span class="text-slate-300">({{ $item->ulasan_total }})</span>
                            </div>
                        @endif
                        <h3 class="text-white text-xl font-semibold">{{ $item->nama_layanan }}</h3>
                        <p class="text-slate-200 text-sm mt-2 leading-relaxed">{{ Str::limit($item->deskripsi, 80) }}</p>
                    </a>
                @empty
                    <p class="text-slate-500 text-center col-span-4">Belum ada layanan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section class="mt-14">
        <h2 class="text-2xl font-bold text-slate-900 font-brand text-center mb-8">Cara Kerja</h2>
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @php
                    $langkah = [];
                    for ($i = 1; $i <= 5; $i++) {
                        $langkah[] = [
                            'no' => $i,
                            'judul' => __("beranda.step{$i}_title"),
                            'teks' => __("beranda.step{$i}_text"),
                        ];
                    }
                @endphp

                @foreach ($langkah as $item)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center">
                        <div class="w-9 h-9 mx-auto mb-4 rounded-full flex items-center justify-center text-white font-semibold"
                            style="background-color: #1F2A44;">
                            {{ $item['no'] }}
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2">{{ $item['judul'] }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $item['teks'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    <section class="py-20">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900">{{ __('beranda.testimoni_title') }}
                </h2>
                <p class="mt-4 text-slate-500">{{ __('beranda.testimoni_subtitle') }}</p>
            </div>

            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($testimoni as $t)
                    @php $nama = $t->user->name ?? 'Pengguna'; @endphp
                    <div class="bg-white rounded-xl p-6 border border-slate-100">
                        <div class="flex items-center gap-3">
                            @if (!empty($t->user->foto))
                                <img src="{{ asset('storage/' . $t->user->foto) }}" alt="{{ $nama }}"
                                    class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div
                                    class="w-10 h-10 rounded-full bg-navy text-white flex items-center justify-center font-semibold text-sm shrink-0">
                                    {{ strtoupper(substr($nama, 0, 1)) }}
                                </div>
                            @endif
                            <p class="font-semibold text-slate-900">{{ $nama }}</p>
                        </div>
                        <div class="text-amber-400 mt-3 text-sm">
                            {{ str_repeat('★', $t->rating) }}<span
                                class="text-slate-300">{{ str_repeat('★', 5 - $t->rating) }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $t->isi_ulasan }}</p>
                    </div>
                @empty
                    <p class="text-slate-500 text-center col-span-4">Belum ada testimoni.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="lokasi" class="lokasi-heading">
        <h2>Lokasi & Konsultasi</h2>
        <p>Kunjungi studio kami atau obrolkan kebutuhan pakaian Anda secara langsung dengan penjahit via chat.</p>
    </section>

    <section class="lokasi-box">
        <div class="map-wrap">
            <iframe src="https://www.google.com/maps?q=-8.011266,112.585444&z=17&output=embed" width="100%"
                height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        <div class="lokasi-info">
            <div class="pin-badge">
                <svg viewBox="0 0 24 24" stroke-width="1.6">
                    <path d="M12 21s-7-6.1-7-11a7 7 0 0 1 14 0c0 4.9-7 11-7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
            </div>
            <div class="label">Kunjungi kami di:</div>
            <div class="address">Jl. Raya Gondowangi Gg. Istana RT 3<br>RW 1 No. 14 Kecamatan Wagir</div>
            <div class="lokasi-buttons">
                <a href="https://www.google.com/maps/dir/?api=1&destination=-8.011266,112.585444" target="_blank"
                    rel="noopener" class="btn-outline">
                    <svg viewBox="0 0 24 24" stroke-width="1.6">
                        <polygon points="3 11 22 2 13 21 11 13 3 11" />
                    </svg>
                    Petunjuk Arah
                </a>
                <a href="/pesan" class="btn-solid">
                    <svg viewBox="0 0 24 24" stroke-width="1.6">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                    Konsultasi via chat
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-slate-900 text-slate-300">
        <div class="max-w-screen-2xl mx-auto px-6 md:px-10 py-16 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <img src="{{ asset('images/logofooter.svg') }}" alt="JahitSantai" class="h-12 w-auto">
                <p class="mt-4 text-sm leading-relaxed text-slate-400">{{ __('beranda.footer_desc') }}</p>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">{{ __('beranda.footer_services_title') }}
                </h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_service_permak') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_service_jahit') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_service_custom') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_service_ukur') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">{{ __('beranda.footer_help_title') }}</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_help_faq') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_help_ukur') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_help_privasi') }}</a></li>
                    <li><a href="#" class="hover:text-white">{{ __('beranda.footer_help_syarat') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold tracking-wide">{{ __('beranda.footer_contact_title') }}</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li>halo@jahitsantai.com</li>
                    <li>+62 812 3456 7890</li>
                    <li>Malang, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 py-6 text-center text-sm text-slate-500">
            © {{ date('Y') }} {{ __('beranda.footer_copyright') }}
        </div>
    </footer>
    @include('chat.tombol')
</body>

</html>