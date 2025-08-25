<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleSheetController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AbsensiController;

// ===== LOGIN & LOGOUT =====
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ===== DASHBOARD / ADMIN ROUTES =====
Route::middleware(['auth', 'is_admin'])->group(function () {

    // Dashboard utama admin
    Route::get('/dashboard', function() {
        return view('dashboard.index');
    })->name('dashboard');

    // Database Karyawan (Google Sheets)
    Route::get('/karyawan', [GoogleSheetController::class, 'index'])->name('karyawan.index');

    // Absensi (Admin view + scan)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');   // halaman absensi
    Route::post('/absensi/scan', [AbsensiController::class, 'scan'])->name('absensi.scan'); // proses scan
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store'); // simpan absensi

    // Rekap Absensi
    Route::get('/rekap-absensi', [AbsensiController::class, 'rekap'])->name('absensi.rekap');

    // Setoran Produksi
    Route::get('/setoran-produksi', function() {
        return view('dashboard.setoran'); 
    })->name('setoran.produksi');

    // Payroll
    Route::get('/payroll', function() {
        return view('dashboard.payroll'); 
    })->name('payroll');
});

// ===== KARYAWAN ROUTES (Absensi via login sendiri) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/absen', [AbsensiController::class, 'form'])->name('absen.form');  // form absensi karyawan
    Route::post('/absen/store', [AbsensiController::class, 'store'])->name('absen.store'); // simpan absensi karyawan
});

// ===== PUBLIC ROUTES =====
Route::get('/', function () {
    return view('welcome');
});

// Route testing Google Sheets (opsional)
Route::get('/google-sheet', [GoogleSheetController::class, 'index']);

