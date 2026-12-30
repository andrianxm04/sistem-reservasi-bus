<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\CekTiketController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KruController;



// halaman akses publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cetak-tiket', [TiketController::class, 'formCetak'])->name('tiket.cetak');
Route::post('/cetak-tiket', [TiketController::class, 'cetak'])->middleware('throttle:10,1'); // maks. 10x per menit
Route::get('/tiket/{reservasi:kode_booking}', [TiketController::class, 'show'])->name('tiket.show');
Route::get('/tiket/{reservasi:kode_booking}/pdf', [TiketController::class, 'pdf'])->name('tiket.pdf');

// akses role guest tanpa akun
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

// semua yang sudah login: profil dan keluar
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

// pengguna: reservasi, pembayaran, tiket
Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/{reservasi:kode_booking}/konfirmasi', [ReservasiController::class, 'konfirmasi'])
        ->name('reservasi.konfirmasi');
    Route::post('/reservasi/{reservasi:kode_booking}/bayar', [ReservasiController::class, 'bayar'])
        ->name('reservasi.bayar');
    Route::patch('/reservasi/{reservasi:kode_booking}/batal', [ReservasiController::class, 'batal'])
        ->name('reservasi.batal');
    Route::get('/tiket-saya', [TiketController::class, 'index'])->name('tiket.index');
});

// admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('jadwal', JadwalController::class)->except('show');
    Route::patch('/reservasi/{reservasi}/verifikasi', [AdminReservasiController::class, 'verifikasi'])
        ->name('reservasi.verifikasi');
    Route::patch('/reservasi/{reservasi}/batal', [AdminReservasiController::class, 'batal'])
        ->name('reservasi.batal');
            Route::get('/reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
});

// kru: jadwal unit armadanya sendiri
Route::get('/jadwal-saya', [KruController::class, 'jadwal'])->middleware(['auth', 'role:kru'])->name('kru.jadwal');

// cek tiket: kru dan admin
Route::middleware(['auth', 'role:kru,admin'])->prefix('cek-tiket')->name('cek-tiket.')->group(function () {
    Route::get('/', [CekTiketController::class, 'index'])->name('index');
    Route::post('/', [CekTiketController::class, 'cari'])->name('cari');
    Route::get('/{kodeBooking}', [CekTiketController::class, 'show'])->name('show');
    Route::patch('/{kodeBooking}', [CekTiketController::class, 'naik'])->name('naik');
});