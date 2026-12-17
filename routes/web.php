<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SertifikasiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // ADMIN: tambah/ubah/hapus — didaftarkan LEBIH DULU agar /karyawan/create
    // tidak tertangkap oleh route /karyawan/{karyawan}
    Route::middleware('admin')->group(function () {
        Route::resource('karyawan', KaryawanController::class)
            ->except(['index', 'show'])->parameters(['karyawan' => 'karyawan']);
        Route::post('karyawan/{karyawan}/sertifikasi', [KaryawanController::class, 'tambahSertifikasi'])
            ->name('karyawan.sertifikasi.store');
        Route::delete('karyawan/{karyawan}/sertifikasi/{sertifikasi}', [KaryawanController::class, 'hapusSertifikasi'])
            ->name('karyawan.sertifikasi.destroy');

        Route::resource('departemen', DepartemenController::class)
            ->except(['index', 'show'])->parameters(['departemen' => 'departemen']);
        Route::resource('jabatan', JabatanController::class)
            ->except(['index', 'show'])->parameters(['jabatan' => 'jabatan']);
        Route::resource('sertifikasi', SertifikasiController::class)
            ->except(['index', 'show'])->parameters(['sertifikasi' => 'sertifikasi']);
    });

    // SEMUA USER LOGIN: lihat data
    Route::resource('karyawan', KaryawanController::class)
        ->only(['index', 'show'])->parameters(['karyawan' => 'karyawan']);
    Route::get('departemen', [DepartemenController::class, 'index'])->name('departemen.index');
    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::get('sertifikasi', [SertifikasiController::class, 'index'])->name('sertifikasi.index');
});
