<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TipeKamarController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminReservasiController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// ===============================================
// 1. RUTE PUBLIK (HOME & RESERVASI PUBLIK)
// ===============================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Alur Cek Ketersediaan (Akses publik, karena tamu bisa cek tanpa login)
Route::get('/reservasi/check', [ReservasiController::class, 'checkAvailabilityForm'])->name('reservasi.check.form');
Route::post('/reservasi/check', [ReservasiController::class, 'checkAvailability'])->name('reservasi.check');

// Alur Pemesanan Final (Akses publik, nanti dialihkan ke login jika diperlukan)
Route::get('/reservasi/detail/{tipeKamar}', [ReservasiController::class, 'showBookingForm'])->name('reservasi.show_form');
Route::post('/reservasi/store', [ReservasiController::class, 'storeReservation'])->name('reservasi.store_final');

// ===============================================
// 2. RUTE TERPROTEKSI (HARUS LOGIN)
// ===============================================
Route::middleware('auth')->group(function () {

    // Rute Dashboard (Dipisahkan berdasarkan role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute Riwayat Reservasi User (Tombol Detail & Batalkan)
    Route::get('/riwayat/{reservasi}', [ReservasiController::class, 'showUserReservation'])->name('reservasi.detail');
    Route::post('/reservasi/{reservasi}/batal', [ReservasiController::class, 'cancelReservation'])->name('reservasi.cancel');

    // Rute Upload Bukti Transfer (TAMBAHAN BARU)
    Route::get('/reservasi/{reservasi}/upload-bukti', [ReservasiController::class, 'showUploadBukti'])->name('reservasi.upload.form');
    Route::post('/reservasi/{reservasi}/upload-bukti', [ReservasiController::class, 'uploadBukti'])->name('reservasi.upload.bukti');

    // Rute Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // ============== PERLINDUNGAN ADMIN ==============
    // Rute ini hanya bisa diakses oleh user dengan role 'admin'
    Route::middleware('check.role:admin')->group(function () {

        // CRUD Data Master
       Route::resource('tipe-kamar', TipeKamarController::class);
       Route::resource('kamar', KamarController::class);

        // NOTE: Taruh route POST non-resource (update status) di atas route resource
       Route::post('admin/reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('admin.reservasi.update_status');

        // Manajemen Semua Reservasi (Route Resource - HARUS di paling bawah)
       Route::resource('admin/reservasi', App\Http\Controllers\AdminReservasiController::class)->names([
            'index' => 'admin.reservasi.index',
            'show' => 'admin.reservasi.show'
        ]);

        Route::patch('/profile/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
        Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');


        // Export Laporan
        Route::get('admin/laporan/csv', [ExportController::class, 'exportCsv'])->name('admin.export.csv');
        Route::get('admin/laporan/pdf', [ExportController::class, 'exportPdf'])->name('admin.export.pdf');
    });

});

// ===============================================
// 3. RUTE AUTENTIKASI (LOGIN/LOGOUT/REGISTER)
// ===============================================
require __DIR__.'/auth.php';
