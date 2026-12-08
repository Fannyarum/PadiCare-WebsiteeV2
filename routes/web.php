<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PadiController;

// 1. Halaman Utama
Route::get('/', [PadiController::class, 'index'])->name('scan.index');

// 2. Proses Analisis Gambar (POST dari Form Upload ke PadiController)
Route::post('/analisis', [PadiController::class, 'predict'])->name('scan.predict');
