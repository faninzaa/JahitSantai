<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JahitSantai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { corePlugins: { preflight: false } }</script>
    <style>
        :where(.chatwrap, .chatwrap *) {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e2e8f0;
        }

        :where(.chatwrap) a {
            color: inherit;
            text-decoration: none;
        }

        :where(.chatwrap) button {
            background: none;
            font: inherit;
            cursor: pointer;
            padding: 0;
        }

        :where(.chatwrap) input {
            font: inherit;
        }

        .content.chat-content {
            padding: 0;
        }

        .chatwrap {
            display: flex;
            height: calc(100vh / var(--zoom) - 86px);
            background: #fff;
            border-top: 1px solid #e2e8f0;
        }

        .chatlist {
            width: 330px;
            flex-shrink: 0;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .chatmain {
            flex: 1;
            min-width: 0;
            min-height: 0;
        }
    </style>
</head>
@php
    $user = auth()->user();
@endphp

<body data-page="Pesan">
    <div class="app">
        <aside>
            <div class="logo">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai">
            </div>
            <nav id="nav"></nav>
        </aside>
        <main>
            <header>
                <label class="pill top-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="2" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-4-4" />
                    </svg>
                    <input placeholder="Cari layanan" aria-label="Cari layanan">
                </label>

                <div class="spacer"></div>

                <div class="bell-wrap" id="bellBtn">
                    <svg class="bell" viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0" />
                    </svg>
                    <div class="menu" id="notifMenu">
                        <div class="stub" style="padding:16px">Belum ada notifikasi.</div>
                    </div>
                </div>

                <div class="me" id="meBtn">
                    <div class="av">
                        @if ($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="{{ $user->name }}"
                                style="width:100%;height:100%;border-radius:50%;object-fit:cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <b>{{ $user->name }}</b>
                        <small>{{ $user->email }}</small>
                    </div>
                    <div class="menu" id="meMenu">
                        <a href="/profil">Profil</a>
                        <a href="/pengaturan">Pengaturan</a>
                        <a href="/login" id="logoutLink" class="red"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">Keluar</a>
                    </div>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
                    @csrf
                </form>
            </header>

            <div class="content chat-content">
                <div class="chatwrap">

                    {{-- Daftar percakapan --}}
                    <section class="chatlist">
                        <div class="p-4">
                            <h2 class="text-lg font-semibold text-[#1E2A4A] mb-3">Message</h2>

                            <input id="cari" type="text" placeholder="Cari pelanggan" aria-label="Cari pelanggan"
                                class="w-full bg-[#EEF2FF] rounded-lg px-3 py-2.5 text-[13px] outline-none">

                            <div class="flex gap-1.5 mt-3">
                                @foreach ($tabs as $k => $v)
                                    <button type="button" data-tab="{{ $k }}"
                                        class="tab-btn px-3 py-1 rounded-full text-[12px] border {{ $k === 'semua' ? 'bg-[#1E2A4A] text-white border-[#1E2A4A]' : 'bg-white text-slate-600 border-slate-200' }}">
                                        {{ $v }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div id="daftarChat" class="flex-1 overflow-y-auto">
                            @forelse ($percakapans as $p)
                                @php
                                    $waktu = optional($p->pesanTerakhir)->created_at;
                                    $labelWaktu = $waktu ? ($waktu->isToday() ? $waktu->format('H.i') : $waktu->format('d/m')) : '';
                                    $isAktif = $aktif && $aktif->id === $p->id;
                                @endphp
                                <a href="{{ route('admin.chat.tampil', $p) }}"
                                    data-nama="{{ strtolower($p->user->name ?? '') }}"
                                    data-jenis="{{ $p->pesanan_id ? 'pesanan' : 'umum' }}"
                                    class="block px-4 py-3 border-l-[3px] {{ $isAktif ? 'bg-slate-200 border-[#1E2A4A]' : 'border-transparent hover:bg-slate-50' }}">
                                    <div class="flex justify-between items-center">
                                        <span
                                            class="text-[15px] font-semibold text-[#1E2A4A]">{{ $p->user->name ?? 'User' }}</span>
                                        <span class="text-[12px] text-slate-500">{{ $labelWaktu }}</span>
                                    </div>
                                    <div class="flex justify-between items-center gap-2">
                                        <span class="text-[13px] text-slate-500 truncate">
                                            {{ \Illuminate\Support\Str::limit(optional($p->pesanTerakhir)->isi, 30) }}
                                        </span>
                                        @if ($p->belum_dibaca > 0)
                                            <span
                                                class="bg-red-500 text-white text-[11px] rounded-full min-w-[18px] h-[18px] px-1 flex items-center justify-center">
                                                {{ $p->belum_dibaca }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @empty
                                <p class="px-4 text-sm text-slate-500">Belum ada percakapan.</p>
                            @endforelse
                        </div>
                    </section>

                    {{-- Panel chat --}}
                    <section class="chatmain">
                        @if ($aktif)
                            @include('chat.panel', ['percakapan' => $aktif, 'sebagai' => 'admin'])
                        @else
                            <div class="h-full flex items-center justify-center text-slate-400 text-sm">
                                Pilih percakapan di sebelah kiri.
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/adminnav.js') }}"></script>
    <script>
            (function () {
                const pairs = [['bellBtn', 'notifMenu'], ['meBtn', 'meMenu']];
                const menus = pairs.map(([b, m]) => [document.getElementById(b), document.getElementById(m)]);

                menus.forEach(([btn, menu]) => {
                    if (!btn || !menu) return;
                    btn.addEventListener('click', (e) => {
                        if (menu.contains(e.target)) return;
                        const open = menu.classList.contains('on');
                        menus.forEach(([, m]) => m && m.classList.remove('on'));
                        if (!open) menu.classList.add('on');
                    });
                });

                document.addEventListener('click', (e) => {
                    menus.forEach(([btn, menu]) => {
                        if (btn && menu && !btn.contains(e.target)) menu.classList.remove('on');
                    });
                });
            })();

        let tabAktif = 'semua';

        function saring() {
            const k = document.getElementById('cari').value.toLowerCase();
            document.querySelectorAll('#daftarChat a').forEach(function (a) {
                const cocokNama = a.dataset.nama.includes(k);
                const cocokTab = tabAktif === 'semua' || a.dataset.jenis === tabAktif;
                a.style.display = (cocokNama && cocokTab) ? '' : 'none';
            });
        }

        document.getElementById('cari').addEventListener('input', saring);

        document.querySelectorAll('.tab-btn').forEach(function (b) {
            b.addEventListener('click', function () {
                tabAktif = b.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(function (x) {
                    const on = x === b;
                    x.classList.toggle('bg-[#1E2A4A]', on);
                    x.classList.toggle('text-white', on);
                    x.classList.toggle('border-[#1E2A4A]', on);
                    x.classList.toggle('bg-white', !on);
                    x.classList.toggle('text-slate-600', !on);
                    x.classList.toggle('border-slate-200', !on);
                });
                saring();
            });
        });
    </script>
</body>

</html>