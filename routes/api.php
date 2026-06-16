<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\PencatatanMeterController;
use App\Http\Controllers\Api\TarifController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health check — publik, tanpa autentikasi (dipakai frontend untuk cek koneksi backend)
Route::get('/health', fn () => response()->json(['success' => true, 'message' => 'OK']))
    ->middleware('throttle:30,1')
    ->name('health');

// Rute autentikasi publik
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login');

// Rute yang membutuhkan autentikasi
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::match(['put', 'post'], '/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Master Data - Tarif (mutasi hanya admin)
    Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
    Route::get('/tarif/{tarif}', [TarifController::class, 'show'])->name('tarif.show');
    Route::middleware('admin')->group(function () {
        Route::post('/tarif', [TarifController::class, 'store'])->name('tarif.store');
        Route::put('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');
        Route::delete('/tarif/{tarif}', [TarifController::class, 'destroy'])->name('tarif.destroy');
    });

    // Master Data - Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');
    Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    // Transaksi - Pencatatan Meter & OCR
    Route::get('/pencatatan-meter', [PencatatanMeterController::class, 'index'])->name('pencatatan-meter.index');
    Route::post('/pencatatan-meter', [PencatatanMeterController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('pencatatan-meter.store');
    Route::get('/pencatatan-meter/{pencatatan_meter}', [PencatatanMeterController::class, 'show'])->name('pencatatan-meter.show');
    Route::match(['put', 'post'], '/pencatatan-meter/{pencatatan_meter}', [PencatatanMeterController::class, 'update'])->name('pencatatan-meter.update');
    Route::delete('/pencatatan-meter/{pencatatan_meter}', [PencatatanMeterController::class, 'destroy'])->name('pencatatan-meter.destroy');
    Route::get('/pelanggan/{pelanggan}/pencatatan-meter', [PencatatanMeterController::class, 'byPelanggan'])->name('pencatatan-meter.by-pelanggan');
    Route::post('/ocr-upload', [PencatatanMeterController::class, 'ocrUpload'])
        ->middleware('throttle:10,1')
        ->name('ocr.upload');

    // Transaksi — Pembayaran (segmen tetap harus sebelum {pembayaran})
    Route::get('/pembayaran/unpaid-bills', [PembayaranController::class, 'unpaidBills'])->name('pembayaran.unpaid-bills');
    Route::get('/pembayaran/by-periode', [PembayaranController::class, 'byPeriode'])->name('pembayaran.by-periode');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
    Route::get('/pelanggan/{pelanggan}/pembayaran', [PembayaranController::class, 'byPelanggan'])->name('pembayaran.by-pelanggan');
});
