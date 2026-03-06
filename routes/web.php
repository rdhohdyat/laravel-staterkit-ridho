<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Auth required)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    }
    )->name('dashboard');
    Route::get('/orders', function () {
        return view('orders');
    }
    )->name('orders');
    Route::get('/settings', [\App\Http\Controllers\ProfileController::class, 'index'])->name('settings');
    Route::put('/settings', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/settings/photo', [\App\Http\Controllers\ProfileController::class, 'updatePhoto'])->name('profile.photo');

    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/analytics', function () {
            return view('analytics');
        }
        );
        Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/components', function () {
            return view('components');
        }
        );
        Route::get('/demo-components', function () {
            return view('demo-components');
        }
        );
        Route::get('/forms', function () {
            return view('forms');
        }
        );
        Route::get('/pricing', function () {
            return view('pricing');
        }
        );
    }
    );
});
