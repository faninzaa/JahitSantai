<?php
$base = '/';
$uploadDir = 'uploads/';

if (!isset($layanan)) {
    $layanan = null;
}
if (empty($layanan)) {
    http_response_code(404);
    exit('Layanan tidak ditemukan.');
}

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$fotoSrc = !empty($layanan['gambar'])
    ? $base . $uploadDir . $layanan['gambar']
    : $base . 'images/placeholder.png';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>JahitSantai – Edit Layanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>css/adminkatalog.css">
    <link rel="stylesheet" href="<?= $base ?>css/navactions.css">
    <link rel="stylesheet" href="<?= $base ?>css/editlay.css">
</head>

<body data-page="Katalog">
    <div class="app">
        <aside>
            <div class="logo">
                <img src="<?= $base ?>images/logoweb.svg" alt="JahitSantai">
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

                <div class="nav-actions">
                    <!-- Bahasa -->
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
                                <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                            <button type="button" class="menu-item lang-opt" data-lang="en" role="menuitem">
                                <span>English</span>
                                <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Notifikasi -->
                    <div class="dd" id="bellWrap">
                        <button type="button" class="icon-btn" id="bellBtn" aria-label="Notifikasi" aria-haspopup="true"
                            aria-expanded="false">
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

                    <!-- Profil -->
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
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="menu" id="meMenu" role="menu">
                            <a href="<?= $base ?>profil" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                                </svg>Profil</a>
                            <a href="<?= $base ?>pengaturan" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="3" />
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                                </svg>Pengaturan</a>
                            <a href="<?= $base ?>login" id="logoutLink" class="red" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                                </svg>Keluar</a>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content">
                <section class="view on">
                    <div class="breadcrumb">
                        <a href="<?= $base ?>dashboardkatalog">Katalog</a> / <b>Edit Layanan</b>
                    </div>
                    <h1>Edit Layanan</h1>
                    <p class="edit-sub">Lengkapi informasi mengenai layanan yang ingin diperbarui.</p>

                    <!-- Dikirim ke proses_edit.php (file untuk memperbarui database) -->
                    <form action="<?= $base ?>proses_edit.php" method="POST" enctype="multipart/form-data"
                        id="editForm">
                        <input type="hidden" name="id" value="<?= e($layanan['id']) ?>">

                        <div class="edit-wrap">
                            <!-- Informasi Layanan -->
                            <div class="card">
                                <h2>Informasi Layanan</h2>

                                <div class="field">
                                    <label for="nama_layanan">Nama Layanan</label>
                                    <input type="text" id="nama_layanan" name="nama_layanan"
                                        value="<?= e($layanan['nama_layanan'] ?? '') ?>" required>
                                </div>

                                <div class="row2">
                                    <div class="field">
                                        <label for="kategori">Kategori Layanan</label>
                                        <input type="text" id="kategori" name="kategori"
                                            value="<?= e($layanan['kategori'] ?? '') ?>" required>
                                    </div>
                                    <div class="field">
                                        <label for="tarif">Tarif Dasar</label>
                                        <input type="text" id="tarif" name="tarif"
                                            value="<?= e($layanan['tarif'] ?? '') ?>" required>
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="durasi">Estimasi Durasi Pengerjaan</label>
                                    <input type="text" id="durasi" name="durasi"
                                        value="<?= e($layanan['durasi'] ?? '') ?>">
                                </div>

                                <div class="field">
                                    <label for="deskripsi">Deskripsi Singkat</label>
                                    <textarea id="deskripsi"
                                        name="deskripsi"><?= e($layanan['deskripsi'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <!-- Foto + Status -->
                            <div>
                                <div class="card card-gap">
                                    <h2>Foto Layanan</h2>
                                    <img class="foto-preview" id="fotoPreview" src="<?= e($fotoSrc) ?>"
                                        data-placeholder="<?= e($base . 'images/placeholder.png') ?>"
                                        alt="<?= e($layanan['nama_layanan'] ?? '') ?>">

                                    <input type="file" name="gambar" id="gambarInput" accept="image/*" hidden>

                                    <div class="foto-btns">
                                        <button type="button" class="btn-outline" id="gantiFotoBtn">Ganti Foto</button>
                                        <button type="button" class="btn-outline danger"
                                            id="hapusFotoBtn">Hapus</button>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="toggle-row">
                                        <div>
                                            <b>Tampilkan di katalog publik</b>
                                            <small>Layanan disembunyikan dari pelanggan jika nonaktif</small>
                                        </div>
                                        <label class="switch">
                                            <input type="checkbox" name="is_published" value="1"
                                                <?= !empty($layanan['is_published']) ? 'checked' : '' ?>>
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="<?= $base ?>dashboardkatalog" class="btn-batal">Batal</a>
                            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>

    <script src="<?= $base ?>js/editlayanan.js"></script>
    <script src="<?= $base ?>js/katalog.js"></script>
</body>

</html>