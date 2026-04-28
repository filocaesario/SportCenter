<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/api/events', [BookingController::class, 'getEvents'])->name('api.events');
});

// ================= ROUTE KHUSUS ADMIN =================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/reservasi', [AdminController::class, 'reservations'])->name('admin.reservations');
    Route::get('/admin/kalender', [AdminController::class, 'calendar'])->name('admin.calendar');
    Route::patch('/admin/booking/{id}', [AdminController::class, 'updateStatus'])->name('admin.booking.update');
    Route::delete('/admin/booking/{id}', [AdminController::class, 'destroy'])->name('admin.booking.destroy');

    Route::get('/admin/lapangan', [AdminController::class, 'indexCourt'])->name('admin.court.index');
    Route::get('/admin/lapangan/tambah', [AdminController::class, 'createCourt'])->name('admin.court.create');
    Route::post('/admin/lapangan', [AdminController::class, 'storeCourt'])->name('admin.court.store');
    Route::get('/admin/lapangan/{id}/edit', [AdminController::class, 'editCourt'])->name('admin.court.edit');
    Route::put('/admin/lapangan/{id}', [AdminController::class, 'updateCourt'])->name('admin.court.update');
    Route::delete('/admin/lapangan/{id}', [AdminController::class, 'destroyCourt'])->name('admin.court.destroy');

    Route::get('/admin/booking/{id}/detail', [AdminController::class, 'show'])->name('admin.booking.show');
    Route::patch('/admin/booking/{id}/pay', [AdminController::class, 'confirmPayment'])->name('admin.booking.pay');
    Route::get('/admin/laporan/cetak', [AdminController::class, 'downloadReport'])->name('admin.report.download');
    Route::get('/admin/ulasan', [AdminController::class, 'indexReviews'])->name('admin.reviews.index');
    Route::delete('/admin/ulasan/{id}', [AdminController::class, 'destroyReview'])->name('admin.reviews.destroy');
});

// ================= ROUTE KHUSUS USER =================
Route::middleware(['auth', 'role:user'])->group(function () {
    
    // 1. Halaman Dashboard (Hanya Info)
    Route::get('/user/dashboard', [BookingController::class, 'index'])->name('user.dashboard');

    // 2. Halaman Booking (Katalog & Formulir) - INI YANG DIPERBAIKI
    Route::get('/user/booking', [BookingController::class, 'booking'])->name('user.booking');

    // 3. Proses Simpan Data Booking
    Route::post('/user/booking', [BookingController::class, 'store'])->name('user.booking.store');

    // 4. Halaman Riwayat & Kalender
    Route::get('/user/riwayat', [BookingController::class, 'history'])->name('user.history');
    Route::get('/user/kalender', function () {
        return view('user.calendar');
    })->name('user.calendar');

    Route::get('/user/booking/{id}/edit', [BookingController::class, 'edit'])->name('user.booking.edit');
    Route::put('/user/booking/{id}', [BookingController::class, 'update'])->name('user.booking.update');
    Route::delete('/user/booking/{id}', [BookingController::class, 'destroy'])->name('user.booking.destroy');

    Route::get('/user/booking/{id}/struk', [BookingController::class, 'receipt'])->name('user.booking.receipt');
    Route::get('/user/booking/{id}/cetak', [BookingController::class, 'downloadStruk'])->name('user.struk.download');
    Route::patch('/user/booking/{id}/hide', [BookingController::class, 'hide'])->name('user.booking.hide');

    Route::get('/user/lapangan/{id}/ulasan', [BookingController::class, 'createReview'])->name('user.court.review');
    Route::post('/user/lapangan/{id}/ulasan', [BookingController::class, 'storeReview'])->name('user.court.review.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__ . '/auth.php';