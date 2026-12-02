<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdPesananController;
use App\Http\Controllers\AdPesananStatusController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\KatalogController as ApiKatalogController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdUlasanController;
use App\Http\Controllers\ChatController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/berandablmlogin', [LayananController::class, 'berandablmlogin'])->name('berandablmlogin');

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/layananblmlogin', [LayananController::class, 'indexBlmLogin']);

Route::get('/tentangblmlogin', function () {
    return view('tentangblmlogin');
});

Route::get('/tentangkami', function () {
    return view('tentangkami');
});

Route::get('/detaillayanan', function () {
    return view('detaillayanan');
});

Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

Route::get('/beranda', [LayananController::class, 'beranda'])->name('beranda');
Route::get('/layanan', [LayananController::class, 'index']);
Route::get('/layanan/{id}', [LayananController::class, 'show']);

Route::get('/api/katalog', [ApiKatalogController::class, 'index']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');

Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/midtrans/notification', [PesananController::class, 'notification']);
Route::middleware('auth')->group(function () {

    Route::get('/profil/profiluser', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil/profiluser', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto.update');
    Route::get('/profil/profilpesanan', [ProfilController::class, 'pesanan'])->name('profil.pesanan');
    Route::get('/profil/profilulasan', [ProfilController::class, 'ulasan'])->name('profil.ulasan');
    Route::get('/profil/profilukuran', [ProfilController::class, 'ukuran'])->name('profil.ukuran');
    Route::post('/profil/profilukuran', [ProfilController::class, 'simpanUkuran'])->name('profil.ukuran.simpan');
    Route::get('/profil/profilpengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/profil/profilpengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/pesanan', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::get('/pesanan/{pesanan}/sukses', [PesananController::class, 'sukses'])->name('pesanan.sukses');
    Route::get('/pesanan/{pesanan}/menunggu', [PesananController::class, 'menunggu'])->name('pesanan.menunggu');
    Route::post('/pesanan/{pesanan}/kirim/{jenis}', [PesananController::class, 'kirimBarang'])->name('pesanan.kirim');
    Route::post('/pesanan/{pesanan}/ulasan', [ProfilController::class, 'simpanUlasan'])->name('ulasan.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboarduser', function () {
        return view('admin.dashboarduser');
    })->name('dashboarduser');

    Route::get('/dashboardberanda', [DashboardController::class, 'index']);
    Route::get('/dashboardkatalog', [KatalogController::class, 'index']);
    Route::get('/dashboardkatalog/tambahlayanan', [KatalogController::class, 'create']);
    Route::post('/dashboardkatalog/tambahlayanan', [KatalogController::class, 'store']);
    Route::get('/dashboardkatalog/{id}/editlayanan', [KatalogController::class, 'edit']);
    Route::put('/dashboardkatalog/{id}', [KatalogController::class, 'update']);

    Route::get('/dashboardpesanan', [AdPesananController::class, 'index'])->name('admin.pesanan');
    Route::patch('/dashboardpesanan/{pesanan}', [AdPesananController::class, 'update'])->name('admin.pesanan.update');
    Route::delete('/dashboardpesanan/{pesanan}', [AdPesananController::class, 'destroy'])->name('admin.pesanan.destroy');
    Route::patch('/dashboardpesanan/{pesanan}/status', [AdPesananStatusController::class, 'update'])->name('admin.pesanan.status');
    Route::get('/dashboardulasan', [AdUlasanController::class, 'index'])->name('admin.ulasan');

    Route::get('/api/users', [UserController::class, 'index']);
    Route::delete('/api/users/{id}', [UserController::class, 'destroy']);
    Route::post('/api/katalog', [ApiKatalogController::class, 'store']);
    Route::delete('/api/katalog/{id}', [ApiKatalogController::class, 'destroy']);

    Route::get('/admin/notif/{id}', function ($id) {
        $n = auth()->user()->notifications()->findOrFail($id);
        $n->markAsRead();
        return redirect($n->data['url']);
    })->name('admin.notif.baca');
});

Route::middleware('auth')->group(function () {
    Route::get('/chat/notif', [ChatController::class, 'notif'])->name('chat.notif');
    Route::get('/chat/umum', [ChatController::class, 'umum'])->name('chat.umum');
    Route::get('/chat/pesanan/{pesanan}', [ChatController::class, 'pesanan'])->name('chat.pesanan');
    Route::get('/chat/{percakapan}/pesan', [ChatController::class, 'ambil'])->name('chat.ambil');
    Route::post('/chat/{percakapan}/pesan', [ChatController::class, 'kirim'])->name('chat.kirim');
});

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->group(function () {
    Route::get('/chat', [ChatController::class, 'inbox'])->name('admin.chat.inbox');
    Route::get('/chat/pesanan/{pesanan}', [ChatController::class, 'pesananAdmin'])->name('admin.chat.pesanan');
    Route::get('/chat/{percakapan}', [ChatController::class, 'tampil'])->name('admin.chat.tampil');
});