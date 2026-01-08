<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\BahanController;
use Illuminate\Support\Facades\Route;


// ===========================
// ===== PUBLIC ROUTES =====
// ===========================
Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('home');

// System health check endpoints (public for monitoring)
Route::get('/health', [App\Http\Controllers\SystemController::class, 'healthCheck'])->name('system.health');
Route::get('/metrics', [App\Http\Controllers\SystemController::class, 'metrics'])->name('system.metrics');

// ===========================
// ===== AUTH CONTROLLER =====
// ===========================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process')->middleware('throttle:5,1'); // Max 5 attempts per minute
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ============================
// ===== DASHBOARD KASIR ======
// ============================
Route::middleware(['auth', 'role:kasir', 'single.session'])->group(function () {
    // Redirect kasir to meja index as default
    Route::get('/kasir', function() {
        return redirect()->route('kasir.meja.index');
    });
    
    Route::get('/kasir/dashboard', function() {
        return redirect()->route('kasir.meja.index');
    });
    
    // Meja routes (Dine In)
    Route::get('/kasir/meja', [App\Http\Controllers\Kasir\MejaController::class, 'index'])->name('kasir.meja.index');
    Route::get('/kasir/meja/{nomor}', [App\Http\Controllers\Kasir\MejaController::class, 'pilihMeja'])->name('kasir.meja.pilih');
    
    // Takeaway routes
    Route::get('/kasir/takeaway', [App\Http\Controllers\Kasir\TakeawayController::class, 'index'])->name('kasir.takeaway.index');
    Route::get('/kasir/takeaway/{nomor}', [App\Http\Controllers\Kasir\TakeawayController::class, 'pilihTakeaway'])->name('kasir.takeaway.pilih');
    
    // Transaksi routes
    Route::get('/kasir/transaksi/create', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'create'])->name('kasir.transaksi.create');
    Route::post('/kasir/transaksi/store', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'store'])->name('kasir.transaksi.store');
    Route::post('/kasir/transaksi/cancel', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'cancel'])->name('kasir.transaksi.cancel');
    Route::get('/kasir/transaksi/menu/{id}', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'getMenuInfo'])->name('kasir.transaksi.menu');
    
    // Real-time cart API routes
    Route::post('/kasir/transaksi/add-to-cart', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'addToCart'])->name('kasir.transaksi.add-to-cart');
    Route::post('/kasir/transaksi/remove-from-cart', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'removeFromCart'])->name('kasir.transaksi.remove-from-cart');
    Route::get('/kasir/transaksi/menu-statuses', [App\Http\Controllers\Kasir\TransaksiKasirController::class, 'getMenuStatuses'])->name('kasir.transaksi.menu-statuses');
    
    // Transaksi History routes
    Route::get('/kasir/transaksi', [App\Http\Controllers\Kasir\TransaksiHistoryController::class, 'index'])->name('kasir.transaksi.history');
    Route::get('/kasir/transaksi/{id}', [App\Http\Controllers\Kasir\TransaksiHistoryController::class, 'show'])->name('kasir.transaksi.show');
    Route::get('/kasir/transaksi/{id}/print', [App\Http\Controllers\Kasir\TransaksiHistoryController::class, 'print'])->name('kasir.transaksi.print');
});


// ===========================
// ===== DASHBOARD ADMIN =====
// ===========================
Route::middleware(['auth', 'role:admin', 'single.session'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard/stats', [AdminController::class, 'getStats'])->name('admin.dashboard.stats');
});


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/menubahan/kategori')
    ->group(function () {

        Route::get('/', [KategoriController::class, 'index'])
            ->name('admin.menubahan.kategori.index');

        Route::get('/create', [KategoriController::class, 'create'])
            ->name('admin.menubahan.kategori.create');

        Route::post('/store', [KategoriController::class, 'store'])
            ->name('admin.menubahan.kategori.store');

        Route::get('/edit/{id}', [KategoriController::class, 'edit'])
            ->name('admin.menubahan.kategori.edit');

        Route::post('/update/{id}', [KategoriController::class, 'update'])
            ->name('admin.menubahan.kategori.update');

        Route::delete('/delete/{id}', [KategoriController::class, 'destroy'])
            ->name('admin.menubahan.kategori.delete');
    });


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/menubahan/menu')
    ->group(function () {

        Route::get('/', [MenuController::class, 'index'])
            ->name('admin.menubahan.menu.index');

        Route::get('/create', [MenuController::class, 'create'])
            ->name('admin.menubahan.menu.create');

        Route::post('/store', [MenuController::class, 'store'])
            ->name('admin.menubahan.menu.store');

        Route::get('/show/{id}', [MenuController::class, 'show'])
            ->name('admin.menubahan.menu.show');

        Route::get('/edit/{id}', [MenuController::class, 'edit'])
            ->name('admin.menubahan.menu.edit');

        Route::put('/update/{id}', [MenuController::class, 'update'])
            ->name('admin.menubahan.menu.update');

        Route::delete('/delete/{id}', [MenuController::class, 'destroy'])
            ->name('admin.menubahan.menu.delete');

        // Manage menu bahans
        Route::get('/{id}/bahans', [MenuController::class, 'manageBahans'])
            ->name('admin.menubahan.menu.manage-bahans');

        Route::post('/{id}/bahans/add', [MenuController::class, 'addBahan'])
            ->name('admin.menubahan.menu.add-bahan');

        Route::delete('/{menuId}/bahans/{bahanId}', [MenuController::class, 'removeBahan'])
            ->name('admin.menubahan.menu.remove-bahan');

    });


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/perusahaan/karyawan')
    ->group(function () {

        Route::get('/', [KaryawanController::class, 'index'])
            ->name('admin.perusahaan.karyawan.index');

        Route::get('/create', [KaryawanController::class, 'create'])
            ->name('admin.perusahaan.karyawan.create');

        Route::post('/store', [KaryawanController::class, 'store'])
            ->name('admin.perusahaan.karyawan.store');

        Route::get('/edit/{id}', [KaryawanController::class, 'edit'])
            ->name('admin.perusahaan.karyawan.edit');

        Route::post('/update/{id}', [KaryawanController::class, 'update'])
            ->name('admin.perusahaan.karyawan.update');

        Route::delete('/delete/{id}', [KaryawanController::class, 'destroy'])
            ->name('admin.perusahaan.karyawan.delete');

    });


    Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/perusahaan/supplier')
    ->group(function () {

        Route::get('/', [SupplierController::class, 'index'])
            ->name('admin.perusahaan.supplier.index');

        Route::get('/create', [SupplierController::class, 'create'])
            ->name('admin.perusahaan.supplier.create');

        Route::post('/store', [SupplierController::class, 'store'])
            ->name('admin.perusahaan.supplier.store');

        Route::get('/edit/{id}', [SupplierController::class, 'edit'])
            ->name('admin.perusahaan.supplier.edit');

        Route::post('/update/{id}', [SupplierController::class, 'update'])
            ->name('admin.perusahaan.supplier.update');

        Route::delete('/delete/{id}', [SupplierController::class, 'destroy'])
            ->name('admin.perusahaan.supplier.delete');

    });


    Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/menubahan/bahan')
    ->group(function () {

        Route::get('/', [BahanController::class, 'index'])
            ->name('admin.menubahan.bahan.index');

        Route::get('/create', [BahanController::class, 'create'])
            ->name('admin.menubahan.bahan.create');

        Route::post('/store', [BahanController::class, 'store'])
            ->name('admin.menubahan.bahan.store');

        Route::get('/edit/{id}', [BahanController::class, 'edit'])
            ->name('admin.menubahan.bahan.edit');

        Route::post('/update/{id}', [BahanController::class, 'update'])
            ->name('admin.menubahan.bahan.update');

        Route::delete('/delete/{id}', [BahanController::class, 'destroy'])
            ->name('admin.menubahan.bahan.delete');

        Route::post('/{id}/add-stock', [BahanController::class, 'addStock'])
            ->name('admin.menubahan.bahan.add-stock');

    });


// ===================
// ===== LAPORAN =====
// ===================
Route::middleware(['auth', 'role:admin'])->prefix('admin/laporan')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/harian', [App\Http\Controllers\Admin\LaporanController::class, 'harian'])->name('admin.laporan.harian');
    Route::get('/mingguan', [App\Http\Controllers\Admin\LaporanController::class, 'mingguan'])->name('admin.laporan.mingguan');
    Route::get('/bulanan', [App\Http\Controllers\Admin\LaporanController::class, 'bulanan'])->name('admin.laporan.bulanan');
    Route::get('/tahunan', [App\Http\Controllers\Admin\LaporanController::class, 'tahunan'])->name('admin.laporan.tahunan');
});



// =====================
// ===== TRANSAKSI =====
// =====================
Route::middleware(['auth', 'role:admin'])->prefix('admin/transaksi')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\TransaksiController::class, 'index'])
        ->name('admin.transaksi.index');
    
    Route::get('/create', [App\Http\Controllers\Admin\TransaksiController::class, 'create'])
        ->name('admin.transaksi.create');
    
    Route::post('/store', [App\Http\Controllers\Admin\TransaksiController::class, 'store'])
        ->name('admin.transaksi.store');
    
    Route::get('/show/{id}', [App\Http\Controllers\Admin\TransaksiController::class, 'show'])
        ->name('admin.transaksi.show');
    
    Route::delete('/delete/{id}', [App\Http\Controllers\Admin\TransaksiController::class, 'destroy'])
        ->name('admin.transaksi.delete');
    
    // API endpoints
    Route::get('/api/menu/{id}', [App\Http\Controllers\Admin\TransaksiController::class, 'getMenuInfo'])
        ->name('admin.transaksi.api.menu');
    
    Route::post('/api/check-availability', [App\Http\Controllers\Admin\TransaksiController::class, 'checkAvailability'])
        ->name('admin.transaksi.api.check-availability');
});

// ============================
// ===== TRANSAKSI BELI =====
// ============================
Route::middleware(['auth', 'role:admin'])->prefix('admin/transaksi-beli')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'index'])
        ->name('admin.transaksi-beli.index');
    
    Route::get('/create', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'create'])
        ->name('admin.transaksi-beli.create');
    
    Route::post('/store', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'store'])
        ->name('admin.transaksi-beli.store');
    
    Route::get('/show/{id}', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'show'])
        ->name('admin.transaksi-beli.show');
    
    Route::get('/print/{id}', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'printStruk'])
        ->name('admin.transaksi-beli.print');
    
    Route::delete('/delete/{id}', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'destroy'])
        ->name('admin.transaksi-beli.delete');
    
    // API endpoints
    Route::get('/api/bahan/{id}', [App\Http\Controllers\Admin\TransaksiBeliController::class, 'getBahanInfo'])
        ->name('admin.transaksi-beli.api.bahan');
});