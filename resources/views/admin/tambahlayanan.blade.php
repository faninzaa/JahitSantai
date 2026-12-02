@php($layanan = $layanan ?? null)
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>JahitSantai – {{ $layanan ? 'Edit Layanan' : 'Tambah Layanan' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adminbase.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navactions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tambahlay.css') }}">
</head>
<body>
    <div class="lf-wrap">
        <header class="lf-header">
            <a href="/dashboardkatalog" class="logo">
                <img src="{{ asset('images/logoweb.svg') }}" alt="JahitSantai">
            </a>

            <div class="spacer"></div>

            <div class="nav-actions">
                {{-- Bahasa --}}
                <div class="dd" id="langWrap">
                    <button type="button" class="icon-btn" id="langBtn" aria-label="Pilih bahasa"
                        aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20 15.3 15.3 0 0 1 0-20Z" />
                        </svg>
                    </button>
                    <div class="menu menu-sm" id="langMenu" role="menu">
                        <button type="button" class="menu-item lang-opt" data-lang="id" role="menuitem">
                            <span>Bahasa Indonesia</span>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </button>
                        <button type="button" class="menu-item lang-opt" data-lang="en" role="menuitem">
                            <span>English</span>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                                stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                        </button>
                    </div>
                </div>

                {{-- Notifikasi --}}
                <div class="dd" id="bellWrap">
                    <button type="button" class="icon-btn" id="bellBtn" aria-label="Notifikasi"
                        aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0" />
                        </svg>
                    </button>
                    <div class="menu" id="notifMenu">
                        <div class="menu-title">Notifikasi</div>
                        <div class="stub">Belum ada notifikasi.</div>
                    </div>
                </div>

                {{-- Profil --}}
                <div class="dd" id="meWrap">
                    <button type="button" class="me" id="meBtn" aria-haspopup="true" aria-expanded="false">
                        <span class="av">
                            <div class="av">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                        </span>
                        <span class="me-text">
                            <b>Admin</b>
                            <small>afaninkaza@gmail.com</small>
                        </span>
                        <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6" /></svg>
                    </button>
                    <div class="menu" id="meMenu" role="menu">
                        <a href="/profil" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                            </svg>Profil</a>
                        <a href="/pengaturan" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                            </svg>Pengaturan</a>
                        <a href="/login" id="logoutLink" class="red" role="menuitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                            </svg>Keluar</a>
                    </div>
                </div>
            </div>
        </header>

        <div class="lf-content">
            <div class="breadcrumb">
                <a href="/dashboardkatalog">Katalog</a> / {{ $layanan ? 'Edit Layanan' : 'Tambah Layanan' }}
            </div>

            <h1>{{ $layanan ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>
            <p class="sub">
                @if($layanan)
                    Perbarui informasi layanan yang sudah ada di katalog.
                @else
                    Masukkan informasi lengkap mengenai layanan baru yang ingin ditambahkan ke katalog.
                @endif
            </p>

            <form action="{{ $layanan ? url('/dashboardkatalog/'.$layanan->id) : url('/dashboardkatalog/tambahlayanan') }}"
                method="POST" enctype="multipart/form-data" id="layananForm">
                @csrf
                @if($layanan) @method('PUT') @endif

                <div class="lf-grid">
                    <section class="card">
                        <h2>Informasi Layanan</h2>

                        <label for="nama_layanan">Nama Layanan</label>
                        <input type="text" id="nama_layanan" name="nama_layanan" placeholder="Permak Rok"
                            value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}">

                        <div class="row2">
                            <div>
                                <label for="kategori">Kategori Layanan</label>
                                <input type="text" id="kategori" name="kategori" placeholder="Permak"
                                    value="{{ old('kategori', $layanan->kategori ?? '') }}">
                            </div>
                            <div>
                                <label for="harga">Tarif Dasar</label>
                                <input type="text" id="harga" name="harga" placeholder="Rp 25.000"
                                    value="{{ old('harga', $layanan->harga ?? '') }}">
                            </div>
                        </div>

                        <label for="estimasi_waktu">Estimasi Durasi Pengerjaan</label>
                        <input type="text" id="estimasi_waktu" name="estimasi_waktu" placeholder="2-3 hari kerja"
                            value="{{ old('estimasi_waktu', $layanan->estimasi_waktu ?? '') }}">

                        <label for="deskripsi">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Layanan pemotongan panjang, pengecilan atau pelebaran lingkar pinggang rok wanita.">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
                    </section>

                    <div class="lf-side">
                        <section class="card">
                            <h2>Foto Layanan</h2>
                            <div class="foto-preview" id="fotoPreview"
                                @if(isset($layanan) && $layanan->gambar)
                                    style="background-image:url('{{ asset('storage/'.$layanan->gambar) }}')"
                                @endif>
                                @if(!isset($layanan) || !$layanan->gambar)
                                    <span class="foto-placeholder">Belum ada foto</span>
                                @endif
                            </div>
                            <input type="file" id="gambarInput" name="gambar" accept="image/*" hidden>
                            <div class="foto-actions">
                                <button type="button" class="btn btn-outline" id="gantiFotoBtn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                                        <circle cx="12" cy="13" r="4" />
                                    </svg>
                                    Ganti Foto
                                </button>
                                <button type="button" class="btn btn-outline red" id="hapusFotoBtn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path
                                            d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6h16Z" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </section>

                        <section class="card toggle-card">
                            <div class="toggle-row">
                                <div>
                                    <h2>Tampilkan di katalog publik</h2>
                                    <p class="hint">Layanan disembunyikan dari pelanggan jika nonaktif</p>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="is_published" id="isPublished"
                                        {{ (!isset($layanan) || $layanan->is_published) ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </section>

                        <div class="lf-actions">
                            <a href="/dashboardkatalog" class="btn btn-outline">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/tambahlayanan.js') }}"></script>
</body>

</html>