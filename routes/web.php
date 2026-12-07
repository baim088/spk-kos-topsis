<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImporKosController;
use App\Http\Controllers\Admin\KosController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KosPublikController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// Rute Publik & Autentikasi Guest (admin yang sedang login dialihkan ke /admin)
Route::middleware('guest')->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/rekomendasi', [RekomendasiController::class, 'form'])->name('rekomendasi.form');
    Route::post('/rekomendasi', [RekomendasiController::class, 'hitung'])->name('rekomendasi.hitung');
    Route::get('/rekomendasi/hasil', [RekomendasiController::class, 'hasil'])->name('rekomendasi.hasil');
    Route::get('/rekomendasi/detail', [RekomendasiController::class, 'detail'])->name('rekomendasi.detail');

    Route::get('/kos/{kos:slug}', [KosPublikController::class, 'show'])->name('kos.show');

    Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AdminSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/rekomendasi', [RekomendasiController::class, 'form'])->name('rekomendasi.form');
        Route::post('/rekomendasi', [RekomendasiController::class, 'hitung'])->name('rekomendasi.hitung');
        Route::get('/rekomendasi/hasil', [RekomendasiController::class, 'hasil'])->name('rekomendasi.hasil');
        Route::get('/rekomendasi/detail', [RekomendasiController::class, 'detail'])->name('rekomendasi.detail');

        Route::post('/kriteria/normalisasi', [KriteriaController::class, 'normalisasi'])
            ->name('kriteria.normalisasi');
        Route::resource('kriteria', KriteriaController::class)
            ->except(['show'])
            ->parameters(['kriteria' => 'kriteria']);

        Route::resource('kos', KosController::class)
            ->except(['show'])
            ->parameters(['kos' => 'kos']);

        Route::get('/impor', [ImporKosController::class, 'create'])->name('impor.create');
        Route::post('/impor', [ImporKosController::class, 'store'])->name('impor.store');
        Route::get('/impor/template', [ImporKosController::class, 'template'])->name('impor.template');

        Route::get('/pengaturan', [PengaturanController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::get('/password', [ProfilController::class, 'editPassword'])->name('password.edit');
        Route::put('/password', [ProfilController::class, 'updatePassword'])->name('password.update');
    });
