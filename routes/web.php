<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC (Guest + User) ====================
// Anyone (logged in or not) can browse the dashboard
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Guest-only auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot password (OTP via SMTP)
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.send-otp');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('password.verify-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('password.verify-otp.submit');
    Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset-form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
});

// ==================== AUTHENTICATED USERS ====================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/reservation', [DashboardController::class, 'makeReservation'])->name('reservation.create');
    Route::get('/reservations', [DashboardController::class, 'myReservations'])->name('reservations');
    Route::post('/reservation/{id}/cancel', [DashboardController::class, 'cancelReservation'])->name('reservation.cancel');

    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change.submit');
});

// ==================== ADMIN (Super + Shop) ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::post('/supermarkets', [AdminController::class, 'createSupermarket'])->name('supermarkets.create');
    Route::put('/supermarkets/{id}', [AdminController::class, 'updateSupermarket'])->name('supermarkets.update');
    Route::delete('/supermarkets/{id}', [AdminController::class, 'deleteSupermarket'])->name('supermarkets.delete');

    Route::post('/products', [AdminController::class, 'createProduct'])->name('products.create');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    Route::put('/prices/{id}', [AdminController::class, 'updatePrice'])->name('prices.update');

    Route::post('/reservations/{id}/delivered', [AdminController::class, 'markDelivered'])->name('reservations.delivered');
    Route::post('/reservations/{id}/cancel', [AdminController::class, 'cancelReservation'])->name('reservations.cancel');
    Route::delete('/reservations/{id}', [AdminController::class, 'deleteReservation'])->name('reservations.delete');
});
