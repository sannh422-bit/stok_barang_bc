<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangExcelController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangRusakController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\TrashController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // GAMBAR BARANG
    Route::get('/gambar-barang/{filename}', function ($filename) {
        $path = storage_path('app/public/gambar-barang/' . $filename);

        if (!is_file($path)) {
            abort(404);
        }

        return response()->file($path);
    })->where('filename', '[A-Za-z0-9._-]+')
      ->name('gambar-barang.show');


    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // MASTER DATA - ADMIN DAN USER
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])
        ->whereNumber('kategori')
        ->name('kategori.show');

    Route::get('/supplier', [SupplierController::class, 'index'])
        ->name('supplier.index');

    Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])
        ->whereNumber('supplier')
        ->name('supplier.show');


    // MASTER DATA - ADMIN SAJA
    Route::middleware('role:admin')->group(function () {

        // BARANG
        Route::get('/barang/template', [BarangExcelController::class, 'template'])
            ->name('barang.template');

        Route::get('/barang/import', [BarangExcelController::class, 'showImportForm'])
            ->name('barang.import.form');

        Route::post('/barang/import', [BarangExcelController::class, 'import'])
            ->name('barang.import');

        Route::get('/barang/export', [BarangExcelController::class, 'export'])
            ->name('barang.export');

        Route::get('/barang/create', [BarangController::class, 'create'])
            ->name('barang.create');

        Route::post('/barang', [BarangController::class, 'store'])
            ->name('barang.store');

        Route::delete('/barang/hapus-massal', [BarangController::class, 'bulkDestroy'])
            ->name('barang.bulk-destroy');

        Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
            ->whereNumber('barang')
            ->name('barang.edit');

        Route::put('/barang/{barang}', [BarangController::class, 'update'])
            ->whereNumber('barang')
            ->name('barang.update');

        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
            ->whereNumber('barang')
            ->name('barang.destroy');


        // KATEGORI
        Route::get('/kategori/create', [KategoriController::class, 'create'])
            ->name('kategori.create');

        Route::post('/kategori', [KategoriController::class, 'store'])
            ->name('kategori.store');

        Route::delete('/kategori/hapus-massal', [KategoriController::class, 'bulkDestroy'])
            ->name('kategori.bulk-destroy');

        Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])
            ->whereNumber('kategori')
            ->name('kategori.edit');

        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])
            ->whereNumber('kategori')
            ->name('kategori.update');

        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
            ->whereNumber('kategori')
            ->name('kategori.destroy');


        // SUPPLIER
        Route::get('/supplier/create', [SupplierController::class, 'create'])
            ->name('supplier.create');

        Route::post('/supplier', [SupplierController::class, 'store'])
            ->name('supplier.store');

        Route::delete('/supplier/hapus-massal', [SupplierController::class, 'bulkDestroy'])
            ->name('supplier.bulk-destroy');

        Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])
            ->whereNumber('supplier')
            ->name('supplier.edit');

        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])
            ->whereNumber('supplier')
            ->name('supplier.update');

        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])
            ->whereNumber('supplier')
            ->name('supplier.destroy');


        // KELOLA PENGGUNA
        Route::resource('users', UserController::class)
            ->except(['show']);


        // KEUANGAN
        Route::resource('modal', ModalController::class);

        Route::delete('/modal/hapus-massal', [ModalController::class, 'bulkDestroy'])
            ->name('modal.bulk-destroy');

        Route::resource('pengeluaran', PengeluaranController::class);

        Route::delete('/pengeluaran/hapus-massal', [PengeluaranController::class, 'bulkDestroy'])
            ->name('pengeluaran.bulk-destroy');

        Route::resource('pemasukan', PemasukanController::class);

        Route::delete('/pemasukan/hapus-massal', [PemasukanController::class, 'bulkDestroy'])
            ->name('pemasukan.bulk-destroy');


        // SAMPAH - ADMIN SAJA
        Route::get('/sampah', [TrashController::class, 'index'])
            ->name('sampah.index');

        Route::delete('/sampah/hapus-massal', [TrashController::class, 'bulkDestroy'])
            ->name('sampah.bulk-destroy');

        Route::post('/sampah/{type}/{id}/restore', [TrashController::class, 'restore'])
            ->whereNumber('id')
            ->name('sampah.restore');
    });


    // TRANSAKSI - ADMIN DAN USER
    Route::resource('barang-masuk', BarangMasukController::class);

    Route::delete('/barang-masuk/hapus-massal', [BarangMasukController::class, 'bulkDestroy'])
        ->middleware('role:admin')
        ->name('barang-masuk.bulk-destroy');

    Route::resource('barang-keluar', BarangKeluarController::class);

    Route::delete('/barang-keluar/hapus-massal', [BarangKeluarController::class, 'bulkDestroy'])
        ->middleware('role:admin')
        ->name('barang-keluar.bulk-destroy');

    Route::resource('barang-rusak', BarangRusakController::class)
        ->except(['show'])
        ->parameters([
            'barang-rusak' => 'barangRusak'
        ]);

    Route::delete('/barang-rusak/hapus-massal', [BarangRusakController::class, 'bulkDestroy'])
        ->middleware('role:admin')
        ->name('barang-rusak.bulk-destroy');


    // LAPORAN - ADMIN DAN USER
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])
        ->name('laporan.stok');

    Route::get('/laporan/barang-masuk', [LaporanController::class, 'barangMasuk'])
        ->name('laporan.barang-masuk');

    Route::get('/laporan/barang-keluar', [LaporanController::class, 'barangKeluar'])
        ->name('laporan.barang-keluar');

    Route::get('/laporan/pendapatan', [LaporanController::class, 'pendapatan'])
        ->name('laporan.pendapatan');


    // PROFILE - ADMIN DAN USER
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // PENDAPATAN
    Route::get('/pendapatan', [DashboardController::class, 'pendapatan'])
        ->name('pendapatan.index');

});

require __DIR__.'/auth.php';
