<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ══ HALAMAN PUBLIK (Bisa diakses tanpa login) ══

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Lapangan
Route::get('/katalog', [CourtController::class, 'index'])->name('courts.index');

// Detail Lapangan
Route::get('/courts/{court}', [CourtController::class, 'show'])->name('courts.show');


// ══ HALAMAN PROTECTED (Harus Login) ══
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Utama User
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Proses Booking Lapangan
    // 1. Menampilkan Form Kalender & Slot Jam
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    
    // 2. Menyimpan data booking ke database
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

    // 3. Menampilkan Invoice / E-Receipt (Baru Ditambahkan)
    Route::get('/bookings/invoice/{id}', [BookingController::class, 'showInvoice'])->name('bookings.invoice');

    // Manajemen Profil User (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memuat rute bawaan Laravel Breeze (Login, Register, Logout)
require __DIR__.'/auth.php';