<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Booking; // Pastikan Model Booking di-import
use App\Http\Controllers\FeedbackController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ══ HALAMAN PUBLIK ══
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CourtController::class, 'index'])->name('courts.index');
Route::get('/courts/{court}', [CourtController::class, 'show'])->name('courts.show');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/feedback', function () {return view('feedback');})->name('feedback');
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store')->middleware('auth');

// ══ HALAMAN PROTECTED (Harus Login) ══
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
    $bookings = \App\Models\Booking::where('user_id', auth()->id())->latest()->get();
    return view('dashboard', compact('bookings'));
})->name('dashboard');

    // Alur Booking
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/payment/{id}', [BookingController::class, 'paymentConfirmation'])->name('bookings.payment');
    Route::post('/bookings/payment/{id}/upload', [BookingController::class, 'uploadProof'])->name('bookings.upload_proof');
    Route::get('/bookings/invoice/{id}', [BookingController::class, 'showInvoice'])->name('bookings.invoice');
});
    // Manajemen Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';