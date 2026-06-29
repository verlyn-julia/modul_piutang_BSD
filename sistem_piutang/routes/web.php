<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KonsumenController;
use App\Http\Controllers\PiutangController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes - Grosir Sembako Modul Piutang
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {

    Session::put('user_logged_in', true);
    Session::put('user_id', 1);
    Session::put('user_name', 'Administrator');
    Session::put('user_role', 'admin');

    return redirect()->route('dashboard');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require auth)
Route::middleware(['auth.custom'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data - Konsumen
    Route::resource('konsumen', KonsumenController::class);

    // Piutang
    Route::get('/piutang', [PiutangController::class, 'index'])->name('piutang.index');
    Route::get('/piutang/create', [PiutangController::class, 'create'])->name('piutang.create');
    Route::post('/piutang', [PiutangController::class, 'store'])->name('piutang.store');
    Route::get('/piutang/{id}', [PiutangController::class, 'show'])->name('piutang.show');
    Route::get('/piutang/{id}/edit', [PiutangController::class, 'edit'])->name('piutang.edit');
    Route::put('/piutang/{id}', [PiutangController::class, 'update'])->name('piutang.update');
    Route::delete('/piutang/{id}', [PiutangController::class, 'destroy'])->name('piutang.destroy');

    // Pembayaran Piutang
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    // Laporan
    Route::get('/laporan/piutang', [LaporanController::class, 'piutang'])->name('laporan.piutang');
    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])->name('laporan.pembayaran');
    Route::get('/laporan/jatuh-tempo', [LaporanController::class, 'jatuhTempo'])->name('laporan.jatuh-tempo');
    Route::get('/laporan/export-piutang', [LaporanController::class, 'exportPiutang'])->name('laporan.export-piutang');
});
