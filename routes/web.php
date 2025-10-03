<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // Halaman untuk menampilkan semua lapangan
    Route::get('/courts', [BookingController::class, 'index'])->name('courts.index.user');

    // Halaman untuk menampilkan detail dan jadwal satu lapangan
    Route::get('/courts/{court}', [BookingController::class, 'show'])->name('courts.show.user');

    // Proses untuk menyimpan booking baru
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

    // Halaman untuk menampilkan riwayat booking pengguna
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('bookings.my');
});

// Rute untuk Admin
// Semua aturan digabung ke dalam satu grup yang benar.
// routes/web.php

Route::middleware(['auth', 'is-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courts', \App\Http\Controllers\Admin\CourtController::class);

    // 2. TAMBAHKAN DUA RUTE INI
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
});