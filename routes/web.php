<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ReminderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect(auth()->check() ? '/dashboard' : '/login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => auth()->user()->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('pengingat'))->name('dashboard');

    Route::get('/pengingat', [ReminderController::class, 'index'])->name('pengingat');
    Route::patch('/pengingat/preferensi', [ReminderController::class, 'togglePreference'])->name('pengingat.preference');
    Route::patch('/pengingat/{food}/dimakan', [ReminderController::class, 'markEaten'])->name('pengingat.eaten');
    Route::patch('/pengingat/{food}/nanti', [ReminderController::class, 'snooze'])->name('pengingat.snooze');
    Route::get('/persediaan', [FoodController::class, 'index'])->name('persediaan');
    Route::post('/persediaan', [FoodController::class, 'store'])->name('persediaan.store');
    Route::put('/persediaan/{food}', [FoodController::class, 'update'])->name('persediaan.update');
    Route::delete('/persediaan/{food}', [FoodController::class, 'destroy'])->name('persediaan.destroy');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('riwayat');

    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
    Route::post('/push/test', [PushSubscriptionController::class, 'test'])->name('push.test');

    Route::put('/profil/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users/{user}', [DashboardController::class, 'show'])->name('users.show');
        Route::delete('/users/{user}', [DashboardController::class, 'destroy'])->name('users.destroy');
    });
});
