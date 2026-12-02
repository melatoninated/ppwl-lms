<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class, 'index']);

// Google SSO
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])
        ->name('notifikasi.baca');

    // Mata Pelajaran
    Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index'])
        ->name('mata-pelajaran.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/mata-pelajaran/create', [MataPelajaranController::class, 'create'])
            ->name('mata-pelajaran.create');

        Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store'])
            ->name('mata-pelajaran.store');

        Route::get('/mata-pelajaran/{mataPelajaran}/edit', [MataPelajaranController::class, 'edit'])
            ->name('mata-pelajaran.edit');

        Route::put('/mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'update'])
            ->name('mata-pelajaran.update');

        Route::delete('/mata-pelajaran/{mataPelajaran}', [MataPelajaranController::class, 'destroy'])
            ->name('mata-pelajaran.destroy');
    });

    Route::middleware('role:siswa')->group(function () {
        Route::post('/mata-pelajaran/join', [MataPelajaranController::class, 'join'])
            ->name('mata-pelajaran.join');
    });

    // CRUD Materi lama tetap dipertahankan
    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/materi/create', [MateriController::class, 'create'])
            ->name('materi.create');

        Route::post('/materi', [MateriController::class, 'store'])
            ->name('materi.store');

        Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])
            ->name('materi.edit');

        Route::put('/materi/{id}', [MateriController::class, 'update'])
            ->name('materi.update');

        Route::delete('/materi/{id}', [MateriController::class, 'destroy'])
            ->name('materi.destroy');
    });
});