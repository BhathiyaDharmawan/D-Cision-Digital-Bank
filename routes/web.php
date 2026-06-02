<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\PenilaianController;

// Route yang bisa diakses SEMUA user yang sudah LOGIN (Admin & User Biasa)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ahp', [AhpController::class, 'showForm'])->name('ahp.form');
    Route::post('/ahp/check', [AhpController::class, 'checkConsistency'])->name('ahp.check');
    Route::post('/ahp/process', [AhpController::class, 'processForm'])->name('ahp.process');
    Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis.index');
    Route::get('/analisis/export', [AnalisisController::class, 'export'])->name('analisis.export');
});

// Route KHUSUS ADMIN (CRUD Data Master)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kriteria', KriteriaController::class);
    Route::resource('subkriteria', SubKriteriaController::class);
    Route::resource('alternatif', AlternatifController::class);
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');
    // Route::get('/analisis/export', [AnalisisController::class, 'export'])->name('analisis.export');
});

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';
