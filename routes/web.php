<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController;

/* LOGIN */

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/login', [AuthController::class, 'prosesLogin'])
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/* HALAMAN SETELAH LOGIN */

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /* SISWA */

    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {

        Route::get('/', [AbsensiController::class, 'index'])
            ->name('siswa.index');

        Route::get('/absensi/tambah', function () {
            return view('siswa.tambah');
        })->name('siswa.absensi.tambah');

        Route::post('/absensi/simpan', [AbsensiController::class, 'simpan'])
            ->name('absensi.simpan');

    });


    /* ADMIN */

    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        Route::get('/', [DashboardController::class, 'admin'])
            ->name('admin.dashboard');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan');

    });


    /* GURU */

    Route::middleware(['role:guru'])->prefix('guru')->group(function () {

        Route::get('/', [DashboardController::class, 'guru'])
            ->name('guru.dashboard');

    });

});
