<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JahitSantai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <style>
        .tablewrap { background:#fff; border:1px solid #E3E8F1; border-radius:16px; overflow-x:auto; }
        table.ul { width:100%; min-width:860px; table-layout:fixed; border-collapse:separate; border-spacing:0; }
        table.ul th { background:#F6F8FC; color:#6B7794; font-size:13px; font-weight:600; text-align:left; padding:14px 20px; border-bottom:1px solid #E8ECF4; }
        table.ul td { padding:14px 20px; font-size:13.5px; color:#1E2A4A; border-bottom:1px solid #F0F3F8; vertical-align:middle; }
        table.ul tbody tr:last-child td { border-bottom:0; }
        table.ul tbody tr:hover td { background:#F9FAFC; }
        table.ul .c { text-align:center; }
        table.ul td.empty { padding:44px 18px; text-align:center; color:#8A94AE; }
        .stars { color:#F5A623; letter-spacing:2px; white-space:nowrap; }
        .stars .off { color:#D5D9E5; }
        .isi { color:#3D4760; line-height:1.5; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
        .tgl { color:#6B7794; white-space:nowrap; }
        nav.pg { display:flex; justify-content:center; align-items:center; gap:8px; margin:35px 0 0; }
        nav.pg a { width:40px; height:40px; display:grid; place-items:center; font-size:16px; color:var(--navy); text-decoration:none; border:1px solid var(--line); border-radius:50%; }
        nav.pg a.on { background:var(--navy); color:#fff; border-color:var(--navy); }
        nav.pg svg { width:18px; height:18px; }
        .filters select.pill { appearance:none; cursor:pointer; color:var(--navy); font:inherit; padding:0 44px 0 25px;
            background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231E2A4A' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 20px center / 18px; }
    </style>
</head>

@php
    $user = Auth::user();
    $notifs = $user->unreadNotifications()->latest()->take(10)->get();
@endphp

<body data-page="Ulasan">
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
                        <circle cx="11" cy="11" r="7" /><path d="M20 20l-4-4" />
                    </svg>
                    <input placeholder="Cari layanan" aria-label="Cari layanan">
                </label>
                <div class="spacer"></div>

                <div class="bell-wrap" id="bellBtn">
                    <svg class="bell" viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0" />
                    </svg>
                    @if ($notifs->count())
                        <span class="bell-badge">{{ $notifs->count() }}</span>
                    @endif
                    <div class="menu" id="notifMenu">
                        @forelse ($notifs as $n)
                            <a href="{{ route('admin.notif.baca', $n->id) }}" style="display:block;padding:12px 16px">
                                {{ $n->data['pesan'] }}
                                <small style="display:block;color:#6b7390">{{ $n->created_at->diffForHumans() }}</small>
                            </a>
                        @empty
                            <div class="stub" style="padding:16px">Belum ada notifikasi.</div>
                        @endforelse
                    </div>
                </div>

                <div class="me" id="meBtn">
                    <div class="av">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                    <div>
                        <b>{{ $user->name }}</b>
                        <small>{{ $user->email }}</small>
                    </div>
                    <div class="menu" id="meMenu">
                        <a href="/profil">Profil</a>
                        <a href="/pengaturan">Pengaturan</a>
                        <a href="/login" class="red"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">Keluar</a>
                    </div>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
            </header>

            <div class="content">
                <section class="view on" id="v-ulasan">
                    <h1>Manajemen Ulasan</h1>

                    <form method="GET" action="{{ route('admin.ulasan') }}" class="filters" id="filterForm">
                        <label class="pill search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7" /><path d="M20 20l-4-4" />
                            </svg>
                            <input name="q" value="{{ request('q') }}" placeholder="Cari ulasan atau pelanggan"
                                aria-label="Cari ulasan">
                        </label>

                        <select name="rating" class="pill sel" onchange="this.form.submit()" aria-label="Filter rating">
                            <option value="">Semua rating</option>
                            @foreach ([5, 4, 3, 2, 1] as $r)
                                <option value="{{ $r }}" @selected((int) request('rating') === $r)>{{ $r }} bintang</option>
                            @endforeach
                        </select>

                        <select name="per_page" class="pill sel" onchange="this.form.submit()" aria-label="Baris per halaman">
                            @foreach ([10, 25, 50] as $n)
                                <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>{{ $n }} baris</option>
                            @endforeach
                        </select>
                    </form>

                    <div class="tablewrap">
                        <table class="ul">
                            <thead>
                                <tr>
                                    <th class="c" style="width:60px">No</th>
                                    <th style="width:180px">Pelanggan</th>
                                    <th style="width:220px">Layanan</th>
                                    <th style="width:130px">Rating</th>
                                    <th>Ulasan</th>
                                    <th style="width:130px">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ulasans as $u)
                                    @php $tgl = $u->waktu ?? $u->created_at; @endphp
                                    <tr>
                                        <td class="c">{{ $ulasans->firstItem() + $loop->index }}</td>
                                        <td><b>{{ $u->user->name ?? '-' }}</b></td>
                                        <td>{{ $u->pesanan->layanan->nama_layanan ?? '-' }}</td>
                                        <td>
                                            <span class="stars" title="{{ $u->rating }} / 5">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= (int) $u->rating)★@else<span class="off">★</span>@endif
                                                @endfor
                                            </span>
                                        </td>
                                        <td><div class="isi">{{ $u->isi_ulasan ?: '-' }}</div></td>
                                        <td class="tgl">{{ $tgl ? $tgl->translatedFormat('j M Y') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty">Belum ada ulasan yang cocok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($ulasans->lastPage() > 1)
                        <nav class="pg" aria-label="Halaman">
                            @unless ($ulasans->onFirstPage())
                                <a href="{{ $ulasans->previousPageUrl() }}" aria-label="Sebelumnya">‹</a>
                            @endunless
                            @foreach ($ulasans->getUrlRange(1, $ulasans->lastPage()) as $page => $url)
                                <a href="{{ $url }}" class="{{ $page === $ulasans->currentPage() ? 'on' : '' }}">{{ $page }}</a>
                            @endforeach
                            @if ($ulasans->hasMorePages())
                                <a href="{{ $ulasans->nextPageUrl() }}" aria-label="Berikutnya">›</a>
                            @endif
                        </nav>
                    @endif
                </section>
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

            const q = document.querySelector('#filterForm input[name="q"]');
            let t;
            if (q) q.addEventListener('input', () => { clearTimeout(t); t = setTimeout(() => q.form.submit(), 500); });
        })();
    </script>
</body>

</html>