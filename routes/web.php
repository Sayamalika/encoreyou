<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\KonserExploreController;
use App\Http\Controllers\Customer\PesananController;
use App\Http\Controllers\Customer\TiketController;
use App\Http\Controllers\Gate\CheckinController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Organizer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\RefundController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/home', fn() => redirect()->route('home'))->name('home.legacy');

Route::get('/konser', [KonserExploreController::class, 'index'])->name('konser.index');
Route::get('/konser/{konser}', [KonserExploreController::class, 'show'])->name('konser.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/kategori/{kategoriTiket}', [CartController::class, 'addCategory'])->name('cart.kategori.store');
Route::post('/keranjang/paket/{paket}', [CartController::class, 'addPackage'])->name('cart.paket.store');
Route::patch('/keranjang/{type}/{id}', [CartController::class, 'update'])
    ->where(['type' => 'kategori|paket', 'id' => '[0-9]+'])
    ->name('cart.update');
Route::delete('/keranjang/{type}/{id}', [CartController::class, 'remove'])
    ->where(['type' => 'kategori|paket', 'id' => '[0-9]+'])
    ->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// customer
Route::middleware(['auth', 'role:customer'])
    ->prefix('akun')->name('customer.')->group(function () {
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/pembayaran', [PesananController::class, 'konfirmasiBayar'])
            ->name('pesanan.pembayaran.store');
        Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
        Route::get('/refund', [RefundController::class, 'index'])->name('refund.index');
        Route::post('/refund', [RefundController::class, 'store'])->name('refund.store');
    });


Auth::routes();

Route::get('/daftar-penyelenggara', [RegisterController::class, 'showOrganizerRegistrationForm'])
    ->middleware('guest')
    ->name('organizer.register');

//cust
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::prefix('akun')->name('customer.')->group(function () {
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/pembayaran', [PesananController::class, 'konfirmasiBayar'])
            ->name('pesanan.pembayaran.store');
        Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
        Route::get('/refund', [RefundController::class, 'index'])->name('refund.index');
        Route::post('/refund', [RefundController::class, 'store'])->name('refund.store');
    });
});


// admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::patch('/verifikasi/organizer/{organizer}', [Admin\VerifikasiController::class, 'verifikasiOrganizer'])->name('verifikasi.organizer');
        Route::patch('/verifikasi/konser/{konser}', [Admin\VerifikasiController::class, 'verifikasiKonser'])->name('verifikasi.konser');

        Route::get('/transaksi', [Admin\TransaksiController::class, 'index'])->name('transaksi.index');
        Route::patch('/transaksi/pesanan/{pesanan}/konfirmasi', [Admin\TransaksiController::class, 'konfirmasiPembayaran'])->name('transaksi.konfirmasi');
        Route::patch('/transaksi/pesanan/{pesanan}/tolak', [Admin\TransaksiController::class, 'tolakPesanan'])->name('transaksi.tolak');
        Route::patch('/transaksi/refund/{refund}', [Admin\TransaksiController::class, 'prosesRefund'])->name('transaksi.refund');

        Route::patch('/pengguna/{pengguna}/toggle', [Admin\PenggunaController::class, 'toggleStatus'])->name('pengguna.toggle');
        Route::resource('pengguna', Admin\PenggunaController::class)->except('show')->parameters(['pengguna' => 'pengguna']);
        Route::resource('role', Admin\RoleController::class)->except('show')->parameters(['role' => 'role']);
        Route::resource('metode', Admin\MetodePembayaranController::class)->except('show');
        Route::resource('genre', Admin\GenreController::class)->except('show');
        Route::resource('kota', Admin\KotaController::class)->except('show')->parameters(['kota' => 'kota']);
    });

// organizer
Route::middleware(['auth', 'role:organizer'])
    ->prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/dashboard', [Organizer\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil-laporan', [Organizer\ProfilLaporanController::class, 'index'])->name('profil-laporan.index');
        Route::put('/profil-laporan/profil', [Organizer\ProfilLaporanController::class, 'updateProfil'])->name('profil-laporan.profil.update');

        Route::resource('konser', Organizer\KonserController::class);
        Route::patch('/konser/{konser}/ajukan', [Organizer\KonserController::class, 'ajukan'])->name('konser.ajukan');

        Route::post('/konser/{konser}/jadwal', [Organizer\JadwalKonserController::class, 'store'])->name('konser.jadwal.store');
        Route::delete('/konser/{konser}/jadwal/{jadwal}', [Organizer\JadwalKonserController::class, 'destroy'])->name('konser.jadwal.destroy');

        Route::post('/konser/{konser}/kategori', [Organizer\KategoriTiketController::class, 'store'])->name('konser.kategori.store');
        Route::delete('/konser/{konser}/kategori/{kategori}', [Organizer\KategoriTiketController::class, 'destroy'])->name('konser.kategori.destroy');

        Route::post('/konser/{konser}/paket', [Organizer\PaketController::class, 'store'])->name('konser.paket.store');
        Route::patch('/konser/{konser}/paket/{paket}/toggle', [Organizer\PaketController::class, 'toggleStatus'])->name('konser.paket.toggle');
        Route::delete('/konser/{konser}/paket/{paket}', [Organizer\PaketController::class, 'destroy'])->name('konser.paket.destroy');

        Route::post('/konser/{konser}/gate', [Organizer\PenugasanGateController::class, 'store'])->name('konser.gate.store');
        Route::delete('/konser/{konser}/gate/{penugasan}', [Organizer\PenugasanGateController::class, 'destroy'])->name('konser.gate.destroy');
    });

// petugas gate
Route::middleware(['auth', 'role:petugas_gate'])
    ->prefix('gate')->name('gate.')->group(function () {
        Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
        Route::post('/checkin', [CheckinController::class, 'store'])->name('checkin.store');
    });
