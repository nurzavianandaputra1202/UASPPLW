<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RatingUlasanController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JenisPropertiController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelaksanaanPekerjaanController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\VerifikasiPemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\VerifikasiPembayaranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PenugasanController;

// Halaman Publik
Route::get('/', function () {
    return view('welcome');
});

// Dashboard berdasarkan Role
Route::middleware('auth')->group(function () {

    Route::get('/home', [
        AuthController::class,
        'home'
    ])->name('dashboard.home');

    Route::get('/dashboard', [
        AuthController::class,
        'dashboard'
    ])->name('dashboard');

    Route::get('/pelanggan/dashboard', [
        AuthController::class,
        'pelangganDashboard'
    ])->middleware('can:make-booking')
        ->name('pelanggan.dashboard');

    Route::get('/petugas/dashboard', [
        AuthController::class,
        'petugasDashboard'
    ])->middleware('can:perform-service')
        ->name('petugas.dashboard');

});

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')
        ->name('login.store');

});

// Logout
Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')
    ->name('logout');

// Master Role
Route::middleware([
    'auth',
    'can:manage-roles'
])->group(function () {

    Route::resource('roles', RoleController::class)
        ->except(['show']);

});

// Master Data
Route::middleware([
    'auth',
    'can:manage-master-data'
])->group(function () {

    Route::resource(
        'kategori-layanan',
        KategoriLayananController::class
    );

    Route::resource(
        'layanan',
        LayananController::class
    );

    Route::resource(
        'jenis-properti',
        JenisPropertiController::class
    )
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);

});

// T4 - Pelaksanaan Pekerjaan Petugas
Route::middleware([
    'auth',
    'can:perform-service',
])->prefix('petugas/pekerjaan')
    ->name('petugas.pekerjaan.')
    ->group(function () {

        Route::get('/', [
            PelaksanaanPekerjaanController::class,
            'index'
        ])->name('index');

        Route::get('/{penugasan}', [
            PelaksanaanPekerjaanController::class,
            'show'
        ])->whereNumber('penugasan')
            ->name('show');

        Route::post('/{penugasan}/respond', [
            PelaksanaanPekerjaanController::class,
            'respond'
        ])->whereNumber('penugasan')
            ->name('respond');

        Route::post('/{penugasan}/depart', [
            PelaksanaanPekerjaanController::class,
            'depart'
        ])->whereNumber('penugasan')
            ->name('depart');

        Route::post('/{penugasan}/start', [
            PelaksanaanPekerjaanController::class,
            'start'
        ])->whereNumber('penugasan')
            ->name('start');

        Route::post('/{penugasan}/finish', [
            PelaksanaanPekerjaanController::class,
            'finish'
        ])->whereNumber('penugasan')
            ->name('finish');

        Route::get('/{penugasan}/foto/{foto}', [
            PelaksanaanPekerjaanController::class,
            'photo'
        ])->whereNumber(['penugasan', 'foto'])
            ->name('photo');

    });

// T1 - Transaksi Pemesanan Pelanggan
Route::middleware([
    'auth',
    'can:make-booking',
])->prefix('pemesanan')
    ->name('pemesanan.')
    ->group(function () {

        Route::get('/', [
            PemesananController::class,
            'index'
        ])->name('index');

        Route::get('/create', [
            PemesananController::class,
            'create'
        ])->name('create');

        Route::post('/', [
            PemesananController::class,
            'store'
        ])->name('store');

        Route::get('/{pemesanan}', [
            PemesananController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('show');

    });

// T2 - Verifikasi Pemesanan
Route::middleware([
    'auth',
    'can:manage-master-data', // sesuaikan dengan nama Gate/Permission admin di proyek Anda
])->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/verifikasi-pemesanan', [
            VerifikasiPemesananController::class,
            'index'
        ])->name('verifikasi-pemesanan.index');

        Route::get('/verifikasi-pemesanan/{pemesanan}', [
            VerifikasiPemesananController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('verifikasi-pemesanan.show');

        Route::post('/verifikasi-pemesanan/{pemesanan}', [
            VerifikasiPemesananController::class,
            'store'
        ])->whereNumber('pemesanan')
            ->name('verifikasi-pemesanan.store');

    });

    // T1 - Upload Pembayaran Pelanggan
Route::middleware([
    'auth',
    'can:make-booking',
])->group(function () {

    Route::post('/pemesanan/{pemesanan}/pembayaran', [
        PembayaranController::class,
        'store'
    ])->whereNumber('pemesanan')
        ->name('pembayaran.store');

});

// T5 - Verifikasi Pembayaran
Route::middleware([
    'auth',
    'can:manage-master-data',
])->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/verifikasi-pembayaran', [
            VerifikasiPembayaranController::class,
            'index'
        ])->name('verifikasi-pembayaran.index');

        Route::get('/verifikasi-pembayaran/{pembayaran}', [
            VerifikasiPembayaranController::class,
            'show'
        ])->whereNumber('pembayaran')
            ->name('verifikasi-pembayaran.show');

        Route::post('/verifikasi-pembayaran/{pembayaran}/verifikasi', [
            VerifikasiPembayaranController::class,
            'store'
        ])->whereNumber('pembayaran')
            ->name('verifikasi-pembayaran.store');

    });
    // Rating dan Ulasan
Route::middleware([
    'auth',
    'can:give-review',
])->group(function () {

    Route::get(
        '/pemesanan/{pemesanan}/rating-ulasan',
        [RatingUlasanController::class, 'create']
    )->name('rating-ulasan.create');

    Route::post(
        '/pemesanan/{pemesanan}/rating-ulasan',
        [RatingUlasanController::class, 'store']
    )->name('rating-ulasan.store');
});

// M2 - Master User (Petugas)
Route::middleware([
    'auth',
    'can:manage-master-data',
])->group(function () {
    Route::resource('users', UserController::class)
        ->parameters(['users' => 'user'])
        ->except(['show']);
});

// T6 - Penugasan Petugas oleh Admin
Route::middleware([
    'auth',
    'can:manage-master-data',
])->prefix('admin/penugasan')
    ->name('admin.penugasan.')
    ->group(function () {

        Route::get('/', [
            PenugasanController::class,
            'index'
        ])->name('index');

        Route::get('/{pemesanan}', [
            PenugasanController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('show');

        Route::post('/{pemesanan}', [
            PenugasanController::class,
            'store'
        ])->whereNumber('pemesanan')
            ->name('store');

    });