<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\StockLog;
use Carbon\Carbon;

// Rute untuk menampilkan form tambah data
Route::get('/items/create', [ItemController::class, 'create'])->name('items.create')->middleware('auth');

// Rute untuk memproses data saat tombol "Simpan" ditekan
Route::post('/items', [ItemController::class, 'store'])->name('items.store')->middleware('auth');

// Rute untuk Data Master: Bahan Baku
Route::get('/items', [ItemController::class, 'index'])->name('items.index')->middleware('auth');

// Rute untuk menghapus data
Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy')->middleware('auth');

// Rute untuk menampilkan form edit dengan data lama
Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit')->middleware('auth');

// Rute untuk memproses perubahan data ke database
Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update')->middleware('auth');

// 1. Jalur untuk menampilkan form login
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// 2. Jalur untuk memproses data saat tombol "Sign In" ditekan
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ... (Rute lainnya) ...

Route::get('/dashboard', function () {
    // 1. Data Dasar
    $totalBahan = Item::count();
    $totalSupplier = Supplier::count();
    $stokKritis = Item::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count();
    $lowStockItems = Item::whereColumn('stok_saat_ini', '<=', 'stok_minimum')
                        ->orderBy('stok_saat_ini', 'asc')
                        ->take(5)
                        ->get();

    // --- DATA BARU UNTUK INDIKATOR ---

    // 2. Persentase Kenaikan Bahan (Bulan ini vs Bulan lalu)
    $bahanBulanIni = Item::whereMonth('created_at', Carbon::now()->month)->count();
    $bahanBulanLalu = Item::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();

    $persentaseBahan = 0;
    if ($bahanBulanLalu > 0) {
        $persentaseBahan = round((($bahanBulanIni - $bahanBulanLalu) / $bahanBulanLalu) * 100);
    } else if ($bahanBulanIni > 0) {
        $persentaseBahan = 100; // Jika bulan lalu 0, tapi bulan ini ada
    }

    // 3. Mitra Baru (Supplier yang ditambahkan bulan ini)
    $mitraBaru = Supplier::whereMonth('created_at', Carbon::now()->month)->count();

    // 4. Transaksi Hari Ini
    $transaksiHariIni = StockLog::whereDate('created_at', Carbon::today())->count();

    // 5. Aktivitas Terakhir (Ambil 5 transaksi terbaru)
    $aktivitasTerakhir = StockLog::with('item')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

    return view('dashboard', compact(
        'totalBahan', 'totalSupplier', 'stokKritis', 'lowStockItems',
        'persentaseBahan', 'mitraBaru', 'transaksiHariIni', 'aktivitasTerakhir'
    ));
})->middleware('auth');

// 4. Jalur untuk logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTE MASTER DATA: SUPPLIER ---
Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index')->middleware('auth');
Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create')->middleware('auth');
Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store')->middleware('auth');
Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit')->middleware('auth');
Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update')->middleware('auth');
Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy')->middleware('auth');

// --- RUTE TRANSAKSI STOK ---
Route::get('/stock-entries', [StockLogController::class, 'index'])->name('stock-entries.index')->middleware('auth');
Route::post('/stock-entries', [StockLogController::class, 'store'])->name('stock-entries.store')->middleware('auth');


// --- RUTE LAPORAN ---
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('auth');
Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print')->middleware('auth');
