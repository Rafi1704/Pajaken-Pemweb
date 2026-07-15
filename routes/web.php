<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rute utama: Arahkan ke home jika sudah login, jika tidak, ke halaman login.
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('homepage.index');
    }
    return view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/home', [HomeController::class, 'index'])->name('homepage.index');

    Route::resource('vehicles', VehicleController::class);

    Route::get('/tax-check', [TaxController::class, 'taxCheck'])->name('tax-check');
    Route::get('/cekpajak', [TaxController::class, 'cekpajak'])->name('cekpajak');
    Route::get('/vehicle-list', [TaxController::class, 'vehicleList'])->name('vehicle-list');
    Route::get('/payment', [TaxController::class, 'payment'])->name('payment');
    Route::post('/process-payment', [TaxController::class, 'processPayment'])->name('process-payment');
    Route::get('/payment-success', [TaxController::class, 'paymentSuccess'])->name('payment-success');

    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])->name('profile.updateProfile');
    Route::patch('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.updateAddress');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.updateAvatar');
    Route::post('/profile/banner', [ProfileController::class, 'updateBanner'])->name('profile.updateBanner');

    Route::get('/pengingat', [ReminderController::class, 'index'])->name('reminder.index');
    Route::post('/pengingat', [ReminderController::class, 'store'])->name('reminder.store');

    Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
    Route::post('/notification/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notification.markAllRead');
});
