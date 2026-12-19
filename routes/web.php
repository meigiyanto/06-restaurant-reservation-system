<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\WaitlistController as AdminWaitlistController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyReservationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\WaitlistController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cek-ketersediaan', [AvailabilityController::class, 'index'])->name('availability');
Route::get('/reservasi/buat', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservasi/sukses/{bookingCode}', [ReservationController::class, 'success'])->name('reservations.success');
Route::get('/daftar-tunggu', [WaitlistController::class, 'create'])->name('waitlist.create');
Route::post('/daftar-tunggu', [WaitlistController::class, 'store'])->name('waitlist.store');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer
Route::middleware('auth')->group(function () {
    Route::get('/reservasi-saya', [MyReservationController::class, 'index'])->name('my.reservations');
    Route::post('/reservasi-saya/{reservation}/batal', [MyReservationController::class, 'cancel'])->name('my.reservations.cancel');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tables', TableController::class)->except(['show']);
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
    Route::get('/waitlist', [AdminWaitlistController::class, 'index'])->name('waitlist.index');
    Route::patch('/waitlist/{entry}/status', [AdminWaitlistController::class, 'updateStatus'])->name('waitlist.status');
    Route::get('/reports/occupancy', [ReportController::class, 'occupancy'])->name('reports.occupancy');
});
