<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Users\ProfileController;
use App\Http\Controllers\Users\RestrictionController;
use App\Http\Controllers\Users\UserAdminController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Member A, Module 1: users and bans (Student Affairs admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserAdminController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserAdminController::class, 'create'])->name('users.create');
        Route::post('/users', [UserAdminController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserAdminController::class, 'show'])->name('users.show');
        Route::put('/users/{user}', [UserAdminController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/reset', [UserAdminController::class, 'sendReset'])->name('users.reset');
        Route::get('/bans', [RestrictionController::class, 'index'])->name('restrictions.index');
        Route::post('/bans', [RestrictionController::class, 'store'])->name('restrictions.store');
        Route::post('/bans/{restriction}/lift', [RestrictionController::class, 'lift'])->name('restrictions.lift');
    });

    // Module routes are added per member:
    // Member A: users, clubs, restrictions   Member B: facilities, bookings, faults
    // Member C: events, registrations, merit Member D: equipment, loans
});
