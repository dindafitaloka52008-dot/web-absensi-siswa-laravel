<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UtilityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAbsensiController;
use App\Http\Controllers\User\AbsensiController as UserAbsensiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    // untuk admin
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('jadwal', JadwalController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('admin-absensi', AdminAbsensiController::class);
        Route::get('/pengaturan-jam', [UtilityController::class, 'index'])->name('utility.index');
        Route::put('/pengaturan-jam', [UtilityController::class, 'update'])->name('utility.update');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
    });

    // untuk siswa
    Route::prefix('pengguna')->group(function () {
        Route::get('/absensi', [UserAbsensiController::class, 'index'])->name('user.dashboard');
        Route::post('/absensi-siswa', [UserAbsensiController::class, 'store'])->name('user.absensi.store');
    });
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
