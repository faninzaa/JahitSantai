<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JahitSantai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminberanda.css') }}">
</head>

<body data-page="Beranda">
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
                        <a href="#" id="logoutLink" class="red"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">Keluar</a>
                    </div>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
                    @csrf
                </form>
            </header>

            <div class="content">
                <section class="view on" id="v-beranda">
                    <h1>Dashboard</h1>

                    @if (session('success'))
                        <div class="flash">{{ session('success') }}</div>
                    @endif

                    {{-- Kartu ringkasan + grafik --}}
                    <div class="top-grid">
                        <div class="stat">
                            <div class="stat-top">
                                <span class="stat-ic">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </span>
                                <span class="stat-label">Pelanggan Aktif</span>
                            </div>
                            <div class="stat-val">{{ $stats['pelanggan'] }}</div>
                        </div>

                        <div class="stat">
                            <div class="stat-top">
                                <span class="stat-ic">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 8V21H3V8" />
                                        <path d="M1 3h22v5H1z" />
                                        <path d="M10 12h4" />
                                    </svg>
                                </span>
                                <span class="stat-label">Total Layanan</span>
                            </div>
                            <div class="stat-val">{{ $stats['layanan'] }}</div>
                        </div>

                        <div class="chart-card">
                            <div class="chart-head">
                                <span class="chart-title">Pemesanan 6 Bulan Terakhir</span>
                                <span class="chart-sum">{{ array_sum($chartData) }} pesanan</span>
                            </div>
                            <div class="chart-box">
                                <canvas id="chartPesanan" aria-label="Grafik jumlah pesanan per bulan"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- Daftar pesanan aktif --}}
                    <div class="panel">
                        <h2>Daftar Pesanan Aktif</h2>
                        <p class="sub">Kelola status pengerjaan dan progres jahitan pelanggan.</p>

                        <div class="tablewrap">
                            <table class="ps">
                                <thead>
                                    <tr>
                                        <th>ID Pesanan</th>
                                        <th>Nama</th>
                                        <th>Layanan</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th class="c">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'paid' => 'Dibayar',
                                            'diproses' => 'Diproses',
                                            'selesai' => 'Selesai',
                                            'batal' => 'Batal',
                                        ];
                                    @endphp
                                    @forelse ($orders as $o)
                                        @php
                                            $allowed = \App\Models\Pesanan::$alur[$o->status] ?? [];
                                            $terkunci = empty($allowed);
                                            $rowLabel = $statusLabels[$o->status] ?? ucfirst($o->status);
                                            $belumDiisi = $o->status === 'menunggu_konfirmasi' && (int) $o->total <= 0;
                                        @endphp
                                        <tr>
                                            <td><span class="oid">#{{ $o->order_id }}</span></td>
                                            <td><span class="cname">{{ $o->nama_penerima ?? '-' }}</span></td>
                                            <td><span class="chip">{{ $o->layanan->nama_layanan ?? '-' }}</span></td>
                                            <td>
                                                @if (!$terkunci)
                                                    <button type="button" class="badge st-btn {{ $o->status }}"
                                                        data-url="{{ route('admin.pesanan.status', $o->id) }}"
                                                        data-status="{{ $o->status }}"
                                                        data-allowed="{{ implode(',', $allowed) }}"
                                                        data-total="{{ (int) $o->total }}" data-order="#{{ $o->order_id }}"
                                                        aria-haspopup="true" aria-expanded="false"
                                                        title="Klik untuk ubah status">
                                                        <span class="st-label">{{ $rowLabel }}</span>
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m6 9 6 6 6-6" />
                                                        </svg>
                                                    </button>
                                                @else
                                                    <span class="badge {{ $o->status }} locked"
                                                        title="Status akhir, tidak bisa diubah lagi">
                                                        <i class="dot"></i>
                                                        <span class="st-label">{{ $rowLabel }}</span>
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                            <rect x="5" y="11" width="14" height="9" rx="2" />
                                                            <path d="M8 11V8a4 4 0 0 1 8 0v3" />
                                                        </svg>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($o->total, 0, ',', '.') }}</td>
                                            <td class="c">
                                                <div class="acts">
                                                    <a href="{{ route('admin.pesanan', ['q' => $o->order_id]) }}"
                                                        class="ico" title="Ubah pesanan"
                                                        aria-label="Ubah pesanan {{ $o->order_id }}">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.8" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M12 20h9" />
                                                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                                        </svg>
                                                    </a>
                                                    <form method="POST"
                                                        action="{{ route('admin.pesanan.destroy', $o->id) }}"
                                                        onsubmit="return confirm('Hapus pesanan #{{ $o->order_id }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="ico" title="Hapus pesanan">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="1.8" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <path
                                                                    d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="empty">Belum ada pesanan aktif.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <a href="{{ route('admin.pesanan') }}" class="more">Lihat semua pesanan →</a>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <div class="sx-menu" id="sxMenu" role="menu" aria-label="Ubah status pesanan"></div>

    <div class="sx-bg" id="sxBg" role="dialog" aria-modal="true" aria-labelledby="sxTitle">
        <div class="sx-box">
            <h3 id="sxTitle">Ubah status pesanan?</h3>
            <p id="sxText"></p>
            <div class="sx-err" id="sxErr"></div>
            <div class="sx-act">
                <button type="button" class="sx-btn" id="sxBatal">Batal</button>
                <button type="button" class="sx-btn pri" id="sxOk">Ya, ubah</button>
            </div>
        </div>
    </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        window.CHART_LABELS = @json($chartLabels);
        window.CHART_DATA = @json($chartData);
    </script>
    <script src="{{ asset('js/adminnav.js') }}"></script>
    <script src="{{ asset('js/adminberanda.js') }}"></script>
    <script>
        (function () {
            const LABEL = @json($statusLabels);
            const menu = document.getElementById('sxMenu');
            const bg = document.getElementById('sxBg');
            const $ = id => document.getElementById(id);
            let aktif = null;   // tombol status yang sedang dibuka
            let tujuan = null;  // status tujuan yang dipilih

            function tutupMenu() {
                menu.classList.remove('show');
                if (aktif) aktif.setAttribute('aria-expanded', 'false');
            }

            function tutupDialog() {
                bg.classList.remove('show');
                tujuan = null;
            }

            // Buka dropdown
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.st-btn');

                if (!btn) {
                    if (!e.target.closest('#sxMenu')) tutupMenu();
                    return;
                }

                if (aktif === btn && menu.classList.contains('show')) {
                    tutupMenu();
                    return;
                }

                aktif = btn;
                const allowed = (btn.dataset.allowed || '').split(',').filter(Boolean);

                menu.innerHTML = '';
                allowed.forEach(function (s) {
                    const o = document.createElement('button');
                    o.type = 'button';
                    o.className = 'sx-opt';
                    o.dataset.status = s;
                    o.setAttribute('role', 'menuitem');
                    o.innerHTML = '<i class="sx-dot ' + s + '"></i>';
                    o.append(LABEL[s] || s);
                    menu.append(o);
                });

                const r = btn.getBoundingClientRect();
                menu.style.top = (r.bottom + window.scrollY + 6) + 'px';
                menu.style.left = (r.left + window.scrollX) + 'px';
                menu.classList.add('show');
                btn.setAttribute('aria-expanded', 'true');
            });

            // Pilih status baru -> tampilkan konfirmasi
            menu.addEventListener('click', function (e) {
                const opt = e.target.closest('.sx-opt');
                if (!opt || !aktif) return;

                tujuan = opt.dataset.status;
                tutupMenu();

                const dari = LABEL[aktif.dataset.status] || aktif.dataset.status;
                const ke = LABEL[tujuan] || tujuan;
                const order = aktif.dataset.order;
                const harga = parseInt(aktif.dataset.total, 10) || 0;

                $('sxErr').style.display = 'none';
                $('sxOk').disabled = false;

                // Belum ada harga -> tidak boleh lanjut dari "Menunggu Konfirmasi"
                if (aktif.dataset.status === 'menunggu_konfirmasi' && harga <= 0) {
                    $('sxText').textContent =
                        'Pesanan ' + order + ' belum punya harga. Isi harga dulu lewat tombol Ubah di halaman Pesanan.';
                    $('sxOk').disabled = true;
                } else {
                    $('sxText').innerHTML =
                        'Pesanan <b>' + order + '</b> akan diubah dari <b>' + dari + '</b> ke <b>' + ke + '</b>. ' +
                        'Status tidak bisa dikembalikan ke tahap sebelumnya.';
                }

                bg.classList.add('show');
            });

            // Konfirmasi -> kirim ke server
            $('sxOk').addEventListener('click', async function () {
                if (!aktif || !tujuan) return;
                const err = $('sxErr');
                err.style.display = 'none';
                this.disabled = true;

                try {
                    const res = await fetch(aktif.dataset.url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ status: tujuan }),
                    });
                    const d = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        err.textContent = d.message || 'Gagal mengubah status.';
                        err.style.display = 'block';
                        this.disabled = false;
                        return;
                    }
                    location.reload();
                } catch (x) {
                    err.textContent = 'Koneksi bermasalah, coba lagi.';
                    err.style.display = 'block';
                    this.disabled = false;
                }
            });

            $('sxBatal').addEventListener('click', tutupDialog);
            bg.addEventListener('click', e => { if (e.target === bg) tutupDialog(); });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') { tutupMenu(); tutupDialog(); }
            });
        })();
    </script>
</body>

</html>