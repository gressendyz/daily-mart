<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardOwnerController;
use App\Http\Controllers\DashboardStaffController;
use App\Http\Middleware\AksesRole;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(AksesRole::class . ':1')->group(function () {
    Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
    Route::get('/satuan/create', [SatuanController::class, 'create'])->name('satuan.create');
    Route::post('/satuan', [SatuanController::class, 'store'])->name('satuan.store');
    Route::get('/satuan/{id}/edit', [SatuanController::class, 'edit'])->whereNumber('id')->name('satuan.edit');
    Route::patch('/satuan/{id}', [SatuanController::class, 'update'])->whereNumber('id')->name('satuan.update');
    Route::delete('/satuan/{id}', [SatuanController::class, 'destroy'])->whereNumber('id')->name('satuan.destroy');

    Route::resource('barang', BarangController::class)
        ->parameters(['barang' => 'id'])
        ->except(['show']);

    Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');
    Route::get('/vendor/create', [VendorController::class, 'create'])->name('vendor.create');
    Route::post('/vendor', [VendorController::class, 'store'])->name('vendor.store');
    Route::get('/vendor/{id}/edit', [VendorController::class, 'edit'])->whereNumber('id')->name('vendor.edit');
    Route::patch('/vendor/{id}', [VendorController::class, 'update'])->whereNumber('id')->name('vendor.update');
    Route::delete('/vendor/{id}', [VendorController::class, 'destroy'])->whereNumber('id')->name('vendor.destroy');

    Route::get('/role', [RoleController::class, 'index'])->name('role.index');
    Route::get('/role/create', [RoleController::class, 'create'])->name('role.create');
    Route::post('/role', [RoleController::class, 'store'])->name('role.store');
    Route::get('/role/{id}/edit', [RoleController::class, 'edit'])->whereNumber('id')->name('role.edit');
    Route::patch('/role/{id}', [RoleController::class, 'update'])->whereNumber('id')->name('role.update');
    Route::delete('/role/{id}', [RoleController::class, 'destroy'])->whereNumber('id')->name('role.destroy');

    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->whereNumber('id')->name('user.edit');
    Route::patch('/user/{id}', [UserController::class, 'update'])->whereNumber('id')->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->whereNumber('id')->name('user.destroy');

    Route::get('/margin-penjualan', [MarginPenjualanController::class, 'index'])
        ->name('margin-penjualan.index');
    Route::get('/margin-penjualan/create', [MarginPenjualanController::class, 'create'])
        ->name('margin-penjualan.create');
    Route::post('/margin-penjualan', [MarginPenjualanController::class, 'store'])
        ->name('margin-penjualan.store');
    Route::get('/margin-penjualan/{id}/edit', [MarginPenjualanController::class, 'edit'])
        ->whereNumber('id')->name('margin-penjualan.edit');
    Route::patch('/margin-penjualan/{id}', [MarginPenjualanController::class, 'update'])
        ->whereNumber('id')->name('margin-penjualan.update');
    Route::delete('/margin-penjualan/{id}', [MarginPenjualanController::class, 'destroy'])
        ->whereNumber('id')->name('margin-penjualan.destroy');
});

// Pengadaan — form dan perubahan untuk Petugas Pengadaan.
Route::middleware(AksesRole::class . ':2')->group(function () {
    Route::get('/pengadaan/create', [PengadaanController::class, 'create'])
        ->name('pengadaan.create');

    Route::post('/pengadaan', [PengadaanController::class, 'store'])
        ->name('pengadaan.store');

    Route::patch('/pengadaan/{id}/detail/{detail}', [PengadaanController::class, 'updateDetail'])
        ->name('pengadaan.detail.update');

    Route::delete('/pengadaan/{id}/detail/{detail}', [PengadaanController::class, 'destroyDetail'])
        ->name('pengadaan.detail.destroy');
});

// Pengadaan — daftar dan detail untuk Petugas Pengadaan dan Owner.
Route::middleware(AksesRole::class . ':2,5')->group(function () {
    Route::get('/pengadaan', [PengadaanController::class, 'index'])
        ->name('pengadaan.index');

    Route::get('/pengadaan/{id}', [PengadaanController::class, 'show'])
        ->name('pengadaan.show');
});

// Penerimaan dan Retur — form dan penyimpanan untuk Petugas Gudang.
Route::middleware(AksesRole::class . ':3')->group(function () {
    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])
        ->name('penerimaan.create');

    Route::post('/penerimaan', [PenerimaanController::class, 'store'])
        ->name('penerimaan.store');

    Route::get('/retur/create/{id}', [ReturController::class, 'create'])
        ->whereNumber('id')
        ->name('retur.create');

    Route::post('/retur/{id}', [ReturController::class, 'store'])
        ->whereNumber('id')
        ->name('retur.store');

    // Pindahkan route form tambahan, edit, update, atau hapus yang sudah ada ke sini.
});

// Penerimaan, Retur, dan Kartu Stok — akses baca untuk Petugas Gudang dan Owner.
Route::middleware(AksesRole::class . ':3,5')->group(function () {
    Route::get('/penerimaan', [PenerimaanController::class, 'index'])
        ->name('penerimaan.index');

    Route::get('/penerimaan/{id}', [PenerimaanController::class, 'show'])
        ->name('penerimaan.show');

    Route::get('/retur', [ReturController::class, 'index'])
        ->name('retur.index');

    Route::get('/retur/pilih-penerimaan', [ReturController::class, 'pilihPenerimaan'])
        ->name('retur.pilih-penerimaan');

    Route::get('/retur/{id}', [ReturController::class, 'show'])
        ->name('retur.show');
});

// Penjualan — form dan penyimpanan untuk Kasir.
Route::middleware(AksesRole::class . ':4')->group(function () {
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])
        ->name('penjualan.create');

    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('penjualan.store');

    // Pindahkan route edit, update, atau hapus penjualan yang sudah ada ke sini.
});

// Penjualan — daftar dan detail untuk Kasir dan Owner.
Route::middleware(AksesRole::class . ':4,5')->group(function () {
    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index');

    Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])
        ->name('penjualan.show');
});

// Kartu Stok — akses baca untuk Kasir, Petugas Gudang, dan Owner.
Route::get('/kartu-stok', [KartuStokController::class, 'index'])
    ->middleware(AksesRole::class . ':2,3,4,5')
    ->name('kartu-stok.index');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/masuk', [AuthController::class, 'home'])->name('daily-mart.home');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Owner
Route::get('/dashboard', [DashboardOwnerController::class, 'index'])
    ->middleware(AksesRole::class . ':5')
    ->name('dashboard.owner');

// Dashboard Staff
Route::get('/dashboard/staff', [DashboardStaffController::class, 'index'])
    ->middleware(AksesRole::class . ':1,2,3,4')
    ->name('dashboard.staff');
