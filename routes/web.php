<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanMingguanPdfController;
use App\Http\Controllers\LocaleController;
use App\Livewire\BarangKeluar\Index as BarangKeluarIndex;
use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Livewire\LaporanMingguan\Index as LaporanMingguanIndex;
use App\Livewire\Material\Index as MaterialIndex;
use App\Livewire\Notifikasi\Index as NotifikasiIndex;
use App\Livewire\Panacipta\Index as PanaciptaIndex;
use App\Livewire\Profile;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::view('/', 'landing')->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);
});

Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('locale/{locale}', [LocaleController::class, 'update'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.update');

/*
|--------------------------------------------------------------------------
| Authenticated - semua user
|
| Halaman ini bersifat read-only bagi role "user". Otorisasi tulis
| (tambah/ubah/hapus) dijaga di dalam komponen Livewire masing-masing
| melalui pemeriksaan $user->isAdmin(), sehingga tidak ada endpoint
| terpisah yang bisa diakses User.
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('barang-masuk', BarangMasukIndex::class)->name('barang-masuk.index');
    Route::get('barang-keluar', BarangKeluarIndex::class)->name('barang-keluar.index');
    Route::get('material', MaterialIndex::class)->name('material.index');
    Route::get('panacipta', PanaciptaIndex::class)->name('panacipta.index');
    Route::get('laporan-mingguan/{laporan}/pdf', LaporanMingguanPdfController::class)->name('laporan-mingguan.pdf');
    Route::get('laporan-mingguan', LaporanMingguanIndex::class)->name('laporan-mingguan.index');
    Route::get('notifikasi', NotifikasiIndex::class)->name('notifikasi.index');

    Route::get('profile', Profile::class)->name('profile');
});
