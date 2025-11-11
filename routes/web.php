<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\Route;

// Use controller for root so the dashboard receives DB-driven metrics
// Protect dashboard with admin authentication: admin must login first
Route::get('/', [DashboardController::class, 'index'])->middleware('auth:admin')->name('home.dashboard');

// General 'login' route used by auth middleware redirects to admin login
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth:admin')->name('dashboard.index');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected admin management routes (requires admin login)
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/tambah', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/simpan', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/edit{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::post('/admin/update{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::get('/admin/hapus{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

route::get('/minuman', [MinumanController::class, 'index'])->name('minuman.index');
route::get('/minuman/tambah', [MinumanController::class, 'create'])->name('minuman.create');
route::post('/minuman/simpan', [MinumanController::class, 'store'])->name('minuman.store');
// If someone visits /minuman/edit with no id in the browser, redirect them to the list
route::get('/minuman/edit', function () {
    return redirect()->route('minuman.index');
})->name('minuman.edit.redirect');

route::get('/minuman/edit/{id}', [MinumanController::class, 'edit'])->name('minuman.edit');
route::post('/minuman/restock/{id}', [MinumanController::class, 'restock'])
    ->name('minuman.restock');
route::post('/minuman/update/{id}', [MinumanController::class, 'update'])->name('minuman.update');
route::get('/minuman/hapus/{id}', [MinumanController::class, 'destroy'])->name('minuman.destroy');

Route::get('/penjualan', action: [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::post('/penjualan/bayar/{id_penjualan}', [PenjualanController:: class,'bayar'])->name('penjualan.bayar');
Route::get('/penjualan/cetak/{id_penjualan}', [PenjualanController::class, 'cetak'])
    ->name('penjualan.cetak');
Route::get('/penjualan/hapus/{id_penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

Route::get('/detailpenjualan/{id}', [DetailPenjualanController::class, 'index'])
    ->name('detailpenjualan.index');

Route::get('/detailpenjualan/tambah/{id}', [DetailPenjualanController::class, 'create'])
    ->name('detailpenjualan.create');

Route::post('/detailpenjualan/simpan/{id}', [DetailPenjualanController::class, 'store'])
    ->name('detailpenjualan.store');

// delete detail by penjualan id + minuman id (we aggregate rows by minuman)
Route::get('/detailpenjualan/hapus/{id_penjualan}/{id_minuman}', [DetailPenjualanController::class, 'destroy'])
    ->name('detailpenjualan.destroy');

// edit aggregated detail (by penjualan + minuman)
Route::get('/detailpenjualan/edit/{id_penjualan}/{id_minuman}', [DetailPenjualanController::class, 'edit'])
    ->name('detailpenjualan.edit');

Route::post('/detailpenjualan/update/{id_penjualan}/{id_minuman}', [DetailPenjualanController::class, 'update'])
    ->name('detailpenjualan.update');




