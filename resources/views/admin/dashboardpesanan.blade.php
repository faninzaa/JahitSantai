<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JahitSantai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminpesanan.css') }}">
</head>

@php
    $user = Auth::user();
    $notifs = $user->unreadNotifications()->latest()->take(10)->get();

    $statusLabels = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'pending'             => 'Pending',
        'paid'                => 'Dibayar',
        'diproses'            => 'Diproses',
        'selesai'             => 'Selesai',
        'batal'               => 'Batal',
    ];

    $cards = [
        ['Total Pesanan', $stats['total']],
        ['Pending', $stats['pending']],
        ['Proses', $stats['proses']],
        ['Total Pendapatan', $stats['pendapatan_fmt']],
    ];
@endphp

<body data-page="Pesanan">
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
                    @if ($notifs->count())
                        <span class="chat-badge">{{ $notifs->count() }}</span>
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
                    <div class="av">
                        <div class="av">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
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

            <div class="content">
                <section class="view on" id="v-pesanan">
                    <h1>Manajemen Pesanan</h1>

                    @if (session('success'))
                        <div class="flash">{{ session('success') }}</div>
                    @endif

                    {{-- Kartu ringkasan --}}
                    <div class="stats">
                        @foreach ($cards as [$cardLabel, $cardValue])
                            <div class="stat">
                                <div class="stat-top">
                                    <span class="stat-ic">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="9" cy="20" r="1.4" />
                                            <circle cx="18" cy="20" r="1.4" />
                                            <path d="M2 3h3l2.6 12.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L21 7H6" />
                                        </svg>
                                    </span>
                                    <span class="stat-label">{{ $cardLabel }}</span>
                                </div>
                                <div class="stat-val">{{ $cardValue }}</div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Filter --}}
                    <form method="GET" action="{{ route('admin.pesanan') }}" class="filters" id="filterForm">
                        <label class="pill search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#1E2A4A" stroke-width="2"
                                stroke-linecap="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M20 20l-4-4" />
                            </svg>
                            <input name="q" value="{{ request('q') }}" placeholder="Cari pesanan"
                                aria-label="Cari pesanan">
                        </label>

                        <select name="layanan" class="pill sel" onchange="this.form.submit()"
                            aria-label="Filter layanan">
                            <option value="">Semua layanan</option>
                            @foreach ($layanans as $l)
                                <option value="{{ $l->id }}" @selected(request('layanan') == $l->id)>
                                    {{ $l->nama_layanan }}
                                </option>
                            @endforeach
                        </select>

                        <select name="status" class="pill sel" onchange="this.form.submit()"
                            aria-label="Filter status">
                            <option value="">Semua status</option>
                            @foreach ($statusLabels as $val => $label)
                                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <select name="per_page" class="pill sel" onchange="this.form.submit()"
                            aria-label="Jumlah baris per halaman">
                            @foreach ([10, 25, 50] as $n)
                                <option value="{{ $n }}" @selected((int) request('per_page', 10) === $n)>
                                    {{ $n }} baris
                                </option>
                            @endforeach
                        </select>
                    </form>

                    {{-- Tabel pesanan --}}
                    <div class="tablewrap">
                        <table class="ps">
                            <thead>
                                <tr>
                                    <th class="c">No</th>
                                    <th>ID Pesanan</th>
                                    <th>Nama</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th class="r">Total</th>
                                    <th class="c">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $o)
                                    @php
                                        $allowed    = \App\Models\Pesanan::$alur[$o->status] ?? [];
                                        $rowLabel   = $statusLabels[$o->status] ?? ucfirst($o->status);
                                        $belumDiisi = $o->status === 'menunggu_konfirmasi' && (int) $o->total <= 0;

                                        $info = [
                                            'order_id'       => $o->order_id,
                                            'nama'           => $o->nama_penerima,
                                            'no_hp'          => $o->no_hp,
                                            'alamat'         => $o->alamat,
                                            'layanan'        => $o->layanan->nama_layanan ?? '-',
                                            'status'         => $o->status,
                                            'catatan'        => $o->catatan,
                                            'catatan_warna'  => $o->catatan_warna,
                                            'foto'           => $o->foto_permak ? asset('storage/' . $o->foto_permak) : null,
                                            'desain'         => $o->desain ? asset('storage/' . $o->desain) : null,
                                            'sumber_kain'    => $o->sumber_kain,
                                            'metode_ukur'    => $o->metode_ukur,
                                            'resleting'      => $o->sumber_resleting,
                                            'perkiraan_kain' => $o->perkiraan_kain,
                                            'harga_jasa'     => (int) $o->harga_jasa,
                                            'harga_kain'     => (int) $o->harga_kain,
                                            'meter_kain'     => $o->meter_kain,
                                            'total'          => (int) $o->total,
                                            'harga_mulai'    => (int) preg_replace('/[^0-9]/', '', $o->layanan->harga ?? '0'),
                                        ];
                                    @endphp
                                    <tr>
                                        <td class="c no">{{ $orders->firstItem() + $loop->index }}</td>
                                        <td>#{{ $o->order_id }}</td>
                                        <td>{{ $o->nama_penerima ?? '-' }}</td>
                                        <td>{{ $o->layanan->nama_layanan ?? '-' }}</td>

                                        <td>
                                            @if (count($allowed))
                                                <button type="button" class="badge st-btn {{ $o->status }}"
                                                    data-url="{{ route('admin.pesanan.status', $o->id) }}"
                                                    data-status="{{ $o->status }}"
                                                    data-allowed="{{ implode(',', $allowed) }}"
                                                    data-total="{{ (int) $o->total }}"
                                                    data-order="#{{ $o->order_id }}"
                                                    aria-haspopup="true" aria-expanded="false"
                                                    title="Klik untuk ubah status">
                                                    <span class="st-label">{{ $rowLabel }}</span>
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="m6 9 6 6 6-6" />
                                                    </svg>
                                                </button>
                                            @else
                                                {{-- Status akhir: terkunci --}}
                                                <span class="badge {{ $o->status }} locked"
                                                    title="Status akhir, tidak bisa diubah lagi">
                                                    <span class="st-label">{{ $rowLabel }}</span>
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="5" y="11" width="14" height="9" rx="2" />
                                                        <path d="M8 11V8a4 4 0 0 1 8 0v3" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </td>

                                        <td class="tot">
                                            @if ($belumDiisi)
                                                <span class="belum">Belum diisi</span>
                                            @else
                                                Rp {{ number_format((int) $o->total, 0, ',', '.') }}
                                            @endif
                                        </td>

                                        <td class="c">
                                            <div class="acts">
                                                {{-- Chat --}}
                                                <a href="{{ route('admin.chat.pesanan', $o->id) }}" class="btn-aksi chat-ico"
                                                    title="Chat pelanggan" aria-label="Chat pesanan {{ $o->order_id }}">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                                    </svg>
                                                    @if (($o->chat_belum_dibaca ?? 0) > 0)
                                                        <span class="chat-badge">{{ $o->chat_belum_dibaca }}</span>
                                                    @endif
                                                </a>

                                                {{-- Ubah --}}
                                                <button type="button" class="btn-aksi btn-edit" title="Ubah pesanan"
                                                    aria-label="Ubah pesanan {{ $o->order_id }}"
                                                    data-url="{{ route('admin.pesanan.update', $o->id) }}"
                                                    data-info="{{ json_encode($info, JSON_UNESCAPED_UNICODE) }}">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 20h9" />
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                                    </svg>
                                                </button>

                                                {{-- Hapus --}}
                                                <form method="POST" action="{{ route('admin.pesanan.destroy', $o->id) }}"
                                                    onsubmit="return confirm('Hapus pesanan #{{ $o->order_id }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-aksi danger" title="Hapus pesanan"
                                                        aria-label="Hapus pesanan {{ $o->order_id }}">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="1.8" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v6M14 11v6" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty">
                                            Tidak ada pesanan yang cocok. Coba ubah kata kunci atau filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginasi --}}
                    @if ($orders->lastPage() > 1)
                        @php
                            $cur  = $orders->currentPage();
                            $last = $orders->lastPage();

                            if ($last <= 7) {
                                $pages = collect(range(1, $last));
                            } else {
                                $pages = collect([1, $last]);
                                for ($i = $cur - 1; $i <= $cur + 1; $i++) {
                                    if ($i > 1 && $i < $last) {
                                        $pages->push($i);
                                    }
                                }
                                $pages = $pages->unique()->sort()->values();
                            }
                            $prevPage = null;
                        @endphp

                        <nav class="pg" aria-label="Halaman">
                            @unless ($orders->onFirstPage())
                                <a href="{{ $orders->previousPageUrl() }}" aria-label="Halaman sebelumnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m18 17-5-5 5-5M11 17l-5-5 5-5" />
                                    </svg>
                                </a>
                            @endunless

                            @foreach ($pages as $p)
                                @if ($prevPage !== null && $p - $prevPage > 1)
                                    <span class="dots">…</span>
                                @endif
                                <a href="{{ $orders->url($p) }}" class="{{ $p === $cur ? 'on' : '' }}"
                                    @if ($p === $cur) aria-current="page" @endif>{{ $p }}</a>
                                @php $prevPage = $p; @endphp
                            @endforeach

                            @if ($orders->hasMorePages())
                                <a href="{{ $orders->nextPageUrl() }}" aria-label="Halaman berikutnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 17 5-5-5-5M13 17l5-5-5-5" />
                                    </svg>
                                </a>
                            @endif
                        </nav>
                    @endif
                </section>
            </div>
        </main>
    </div>

    {{-- Menu ubah status --}}
    <div class="st-menu" id="stMenu" role="menu" aria-label="Ubah status pesanan">
        @foreach ($statusLabels as $val => $label)
            <button type="button" class="st-opt" data-status="{{ $val }}" role="menuitem">
                <span class="dot {{ $val }}"></span>{{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Modal ubah harga pesanan --}}
    <div class="md-bg" id="mdBg" role="dialog" aria-modal="true" aria-labelledby="mdTitle">
        <div class="md">
            <div class="md-head">
                <div>
                    <h2 id="mdTitle">Detail Pesanan</h2>
                    <div class="md-sub" id="mdSub"></div>
                </div>
                <button type="button" class="md-x" id="mdClose" aria-label="Tutup">&times;</button>
            </div>

            <div class="md-sec" style="border-top:0;padding-top:0;margin-top:0">
                <h3>Pelanggan</h3>
                <dl id="mdCust"></dl>
            </div>

            <div class="md-sec">
                <h3>Pesanan</h3>
                <dl id="mdOrder"></dl>
                <div id="mdImgs"></div>
            </div>

            <div class="md-sec">
                <h3>Harga</h3>
                <p id="mdLock" style="display:none;font-size:12px;color:#92400E;margin:0 0 10px">
                    Harga sudah dikirim ke pelanggan dan tidak bisa diubah lagi.
                </p>
                <div class="md-grid">
                    <div>
                        <label for="mdJasa">Harga jasa (Rp)</label>
                        <input type="number" id="mdJasa" min="0" step="1000">
                    </div>
                    <div id="mdKainWrap">
                        <label for="mdKain">Harga kain (Rp)</label>
                        <input type="number" id="mdKain" min="0" step="1000">
                    </div>
                    <div id="mdMeterWrap">
                        <label for="mdMeter">Meter kain</label>
                        <input type="number" id="mdMeter" min="0" step="0.05">
                    </div>
                </div>
                <div class="md-total"><span>Total</span><span id="mdTotal">Rp 0</span></div>
                <div class="md-err" id="mdErr"></div>
            </div>

            <div class="md-act">
                <button type="button" class="md-btn" id="mdBatal">Tutup</button>
                <button type="button" class="md-btn" id="mdSimpan">Simpan</button>
                <button type="button" class="md-btn pri" id="mdKirim">Simpan &amp; minta pembayaran</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/pagination.js') }}"></script>
    <script src="{{ asset('js/adminpesanan.js') }}"></script>
    <script src="{{ asset('js/adminnav.js') }}"></script>

    {{-- Filter opsi menu status sesuai alur yang diizinkan --}}
    <script>
        // Capture phase supaya jalan sebelum handler di adminpesanan.js
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.st-btn');
            if (!btn) return;

            const allowed = (btn.dataset.allowed || '').split(',').filter(Boolean);
            document.querySelectorAll('#stMenu .st-opt').forEach(function (opt) {
                const ok = allowed.includes(opt.dataset.status);
                opt.disabled = !ok;
                opt.style.display = ok ? '' : 'none';
            });
        }, true);
    </script>

    {{-- Modal ubah harga --}}
    <script>
        (function () {
            const $ = id => document.getElementById(id);
            const bg = $('mdBg');
            let url = '';
            let info = null;

            const rp = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            const teks = v => (v === null || v === undefined || v === '') ? '-' : v;
            const NAMA = {
                pelanggan: 'Dari pelanggan',
                penjahit: 'Dari penjahit',
                ukur_sendiri: 'Ukur sendiri',
                sampel: 'Kirim sampel baju',
            };

            function baris(dl, label, nilai) {
                const dt = document.createElement('dt');
                dt.textContent = label;
                const dd = document.createElement('dd');
                dd.textContent = teks(nilai);
                dl.append(dt, dd);
            }

            function hitung() {
                $('mdTotal').textContent = rp((+$('mdJasa').value || 0) + (+$('mdKain').value || 0));
            }

            function buka(btn) {
                url = btn.dataset.url;
                info = JSON.parse(btn.dataset.info);
                $('mdSub').textContent = '#' + info.order_id + ' · ' + info.layanan;

                const cust = $('mdCust');
                cust.innerHTML = '';
                baris(cust, 'Nama', info.nama);
                baris(cust, 'No. Telp', info.no_hp);
                baris(cust, 'Alamat', info.alamat);

                const ord = $('mdOrder');
                ord.innerHTML = '';
                baris(ord, 'Catatan', info.catatan);
                if (info.catatan_warna) baris(ord, 'Catatan warna', info.catatan_warna);
                if (info.sumber_kain) baris(ord, 'Kain', NAMA[info.sumber_kain] || info.sumber_kain);
                if (info.metode_ukur) baris(ord, 'Ukuran', NAMA[info.metode_ukur] || info.metode_ukur);
                if (info.resleting) baris(ord, 'Resleting', NAMA[info.resleting] || info.resleting);
                if (info.perkiraan_kain) baris(ord, 'Perkiraan kain', info.perkiraan_kain + ' m');

                const imgs = $('mdImgs');
                imgs.innerHTML = '';
                [['Foto pakaian', info.foto], ['Desain', info.desain]].forEach(function ([cap, src]) {
                    if (!src) return;
                    const a = document.createElement('a');
                    a.href = src;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    const im = document.createElement('img');
                    im.src = src;
                    im.alt = cap;
                    im.className = 'md-img';
                    a.append(im);
                    imgs.append(a);
                });

                const bisaHarga = info.status === 'menunggu_konfirmasi';
                const kainDariPenjahit = info.sumber_kain === 'penjahit';

                $('mdJasa').value = info.harga_jasa || info.harga_mulai || '';
                $('mdKain').value = info.harga_kain || '';
                $('mdMeter').value = info.meter_kain || info.perkiraan_kain || '';
                ['mdJasa', 'mdKain', 'mdMeter'].forEach(i => $(i).disabled = !bisaHarga);

                $('mdKainWrap').style.display = kainDariPenjahit ? '' : 'none';
                $('mdMeterWrap').style.display = kainDariPenjahit ? '' : 'none';
                $('mdLock').style.display = bisaHarga ? 'none' : 'block';
                $('mdSimpan').style.display = bisaHarga ? '' : 'none';
                $('mdKirim').style.display = bisaHarga ? '' : 'none';
                $('mdBatal').textContent = bisaHarga ? 'Batal' : 'Tutup';
                $('mdErr').style.display = 'none';

                if (bisaHarga) hitung();
                else $('mdTotal').textContent = rp(info.total);

                bg.classList.add('show');
            }

            function tutup() {
                bg.classList.remove('show');
            }

            async function simpan(kirim) {
                const err = $('mdErr');
                err.style.display = 'none';

                if (!(+$('mdJasa').value > 0)) {
                    err.textContent = 'Harga jasa wajib diisi.';
                    err.style.display = 'block';
                    return;
                }

                const tombol = [$('mdSimpan'), $('mdKirim')];
                tombol.forEach(b => b.disabled = true);

                try {
                    const res = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            harga_jasa: +$('mdJasa').value,
                            harga_kain: +$('mdKain').value || 0,
                            meter_kain: $('mdMeter').value === '' ? null : +$('mdMeter').value,
                            kirim: kirim,
                        }),
                    });
                    const d = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        err.textContent = d.message || 'Gagal menyimpan. Periksa isian.';
                        err.style.display = 'block';
                        return;
                    }
                    location.reload();
                } catch (e) {
                    err.textContent = 'Koneksi bermasalah, coba lagi.';
                    err.style.display = 'block';
                } finally {
                    tombol.forEach(b => b.disabled = false);
                }
            }

            document.addEventListener('click', function (e) {
                const b = e.target.closest('.btn-edit');
                if (b) buka(b);
            });
            $('mdClose').addEventListener('click', tutup);
            $('mdBatal').addEventListener('click', tutup);
            bg.addEventListener('click', function (e) { if (e.target === bg) tutup(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
            ['mdJasa', 'mdKain'].forEach(i => $(i).addEventListener('input', hitung));
            $('mdSimpan').addEventListener('click', () => simpan(false));
            $('mdKirim').addEventListener('click', () => simpan(true));
        })();
    </script>
</body>

</html>