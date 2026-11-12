
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;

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

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | MASTER DATA - ADMIN DAN USER BISA MELIHAT
    |--------------------------------------------------------------------------
    */

    // BARANG
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/{barang}', [BarangController::class, 'show'])
        ->whereNumber('barang')
        ->name('barang.show');


    // KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])
        ->whereNumber('kategori')
        ->name('kategori.show');


    // SUPPLIER
    Route::get('/supplier', [SupplierController::class, 'index'])
        ->name('supplier.index');

    Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])
        ->whereNumber('supplier')
        ->name('supplier.show');


    /*
    |--------------------------------------------------------------------------
    | MASTER DATA - ADMIN SAJA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // BARANG
        Route::get('/barang/create', [BarangController::class, 'create'])
            ->name('barang.create');

        Route::post('/barang', [BarangController::class, 'store'])
            ->name('barang.store');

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

        Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])
            ->whereNumber('supplier')
            ->name('supplier.edit');

        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])
            ->whereNumber('supplier')
            ->name('supplier.update');

        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])
            ->whereNumber('supplier')
            ->name('supplier.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI - ADMIN DAN USER
    |--------------------------------------------------------------------------
    */

    Route::resource('barang-masuk', BarangMasukController::class);

    Route::resource('barang-keluar', BarangKeluarController::class);


    /*
    |--------------------------------------------------------------------------
    | LAPORAN - ADMIN DAN USER
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan/stok', [LaporanController::class, 'stok'])
        ->name('laporan.stok');

    Route::get('/laporan/barang-masuk', [LaporanController::class, 'barangMasuk'])
        ->name('laporan.barang-masuk');

    Route::get('/laporan/barang-keluar', [LaporanController::class, 'barangKeluar'])
        ->name('laporan.barang-keluar');

    Route::get('/laporan/pendapatan', [LaporanController::class, 'pendapatan'])
        ->name('laporan.pendapatan');


    /*
    |--------------------------------------------------------------------------
    | KELOLA PENGGUNA - ADMIN SAJA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);
    });


    /*
    |--------------------------------------------------------------------------
    | PROFILE - ADMIN DAN USER
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | PENDAPATAN
    |--------------------------------------------------------------------------
    */

    Route::get('/pendapatan', [DashboardController::class, 'pendapatan'])
        ->name('pendapatan.index');

});

require __DIR__.'/auth.php';
