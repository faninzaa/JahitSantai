<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>JahitSantai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminkatalog.css') }}">
</head>

<body data-page="Katalog">
    <div class="app">
        <aside>
            <div class="logo">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai" class="h-13 w-13">
            </div>
            <nav id="nav"></nav>
        </aside>
        <main>
            <header>
                <label class="pill top-search"><svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="2"
                        stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-4-4" />
                    </svg><input placeholder="Cari layanan" aria-label="Cari layanan"></label>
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
                        <div class="av">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                    </div>
                    <div>
                        <b>{{ Auth::user()->name }}</b>
                        <small>{{ Auth::user()->email }}</small>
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
            <div class="content">
                <section class="view on" id="v-katalog">
                    <h1>Manajemen Katalog Layanan</h1>
                    <div class="filters">
                        <label class="pill search"><svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M20 20l-4-4" />
                            </svg><input id="searchLayanan" placeholder="Cari layanan"
                                aria-label="Cari layanan"></label>
                        <select id="statusFilter" class="pill sel">
                            <option value="all">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                        <select id="kategoriFilter" class="pill sel">
                            <option value="all">Semua kategori</option>
                            <option value="Permak">Permak</option>
                            <option value="Kustom Desain">Kustom Desain</option>
                        </select>
                        <select id="perPage" class="pill sel" aria-label="Baris per halaman">
                            <option value="10">10 baris</option>
                            <option value="25">15 baris</option>
                            <option value="50">20 baris</option>
                        </select>
                        <a href="/dashboardkatalog/tambahlayanan" class="btn-tambah">Tambah Layanan</a>
                    </div>
                    <div class="tablewrap">
                        <table class="k">
                            <thead>
                                <tr>
                                    <th class="c">No</th>
                                    <th>Nama Layanan</th>
                                    <th>Gambar</th>
                                    <th>Harga</th>
                                    <th>Deskripsi</th>
                                    <th class="c" style="width:150px">Status</th>
                                    <th class="c">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kb"></tbody>
                        </table>
                    </div>
                    <div class="pg" data-pg></div>
                </section>
            </div>
        </main>
    </div>
    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/katalog.js') }}"></script>
    <script src="{{ asset('js/adminnav.js') }}"></script>
</body>

</html>