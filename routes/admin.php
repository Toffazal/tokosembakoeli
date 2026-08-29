<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\TrainingModelController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin');

    Route::post('/admin/training/run', [TrainingModelController::class, 'runManualTraining'])->name('admin.training.run');
    Route::get('/admin/training/status', [TrainingModelController::class, 'checkStatus'])->name('admin.training.status');
    Route::resource('/admin/training', TrainingModelController::class)->names('admin.training');

    Route::resource('/admin/kategori', KategoriController::class)->names('admin.kategori');

    Route::get('/admin/produk/export', [ProdukController::class, 'exportExcel'])->name('admin.produk.export');
    Route::get('/admin/produk/import-template', [ProdukController::class, 'downloadTemplate'])->name('admin.produk.importTemplate');
    Route::post('/admin/produk/import', [ProdukController::class, 'importExcel'])->name('admin.produk.import');
    Route::post('/admin/produk/tambahStok', [ProdukController::class, 'tambahStok'])->name('admin.produk.tambahStok');
    Route::resource('/admin/produk', ProdukController::class)->names('admin.produk');

    Route::get('/admin/transaksi/export', [TransaksiController::class, 'exportExcel'])->name('admin.transaksi.export');
    Route::get('/admin/transaksi/import-template', [TransaksiController::class, 'downloadTemplate'])->name('admin.transaksi.importTemplate');
    Route::post('/admin/transaksi/import', [TransaksiController::class, 'importExcel'])->name('admin.transaksi.import');
    Route::get('/admin/transaksi/{id}/print-thermal', [TransaksiController::class, 'printThermal'])
        ->name('admin.transaksi.printThermal');
    Route::get('/admin/transaksi/{id}/print', [TransaksiController::class, 'print'])
        ->name('admin.transaksi.print');
    Route::resource('/admin/transaksi', TransaksiController::class)->names('admin.transaksi');

    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/{tanggal}', [LaporanController::class, 'show'])->name('admin.laporan.show');

    Route::get('/admin/website', [WebsiteController::class, 'index'])->name('admin.website');
    Route::put('/admin/website/update', [WebsiteController::class, 'update'])->name('admin.website.update');
});
