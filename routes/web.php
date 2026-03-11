<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

/*
|----------------------------------------------------------------------
| Web Routes
|----------------------------------------------------------------------
*/

// Landing page (public)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// -- Auth routes from Breeze --
require __DIR__ . '/auth.php';

// Protected routes (auth + email verified)
Route::middleware(['auth', 'verified'])->group(function () {

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Items CRUD
    Route::resource('/items', ItemController::class)->except(['show']);

    // Kasir (POS) — must be before riwayat to avoid route conflict
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/kasir/search', [KasirController::class, 'searchItems'])->name('kasir.search');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');

    // Catatan Kasir (Riwayat)
    Route::get('/kasir/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/kasir/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::delete('/kasir/riwayat/{id}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');

    // Invoice
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoice.index');
    Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
    Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])->name('invoice.download');
    Route::get('/invoice/{id}/print', [InvoiceController::class, 'print'])->name('invoice.print');
});
