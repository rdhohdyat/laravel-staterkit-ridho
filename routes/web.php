<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class , 'login']);
    Route::get('/register', [AuthController::class , 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class , 'register']);
});

Route::post('/logout', [AuthController::class , 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Auth required)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
            return view('dashboard'); }
        )->name('dashboard');
        Route::get('/orders', function () {
            return view('orders'); }
        )->name('orders');
        Route::get('/settings', function () {
            return view('settings'); }
        )->name('settings');

        // Admin Only Routes
        Route::middleware('role:admin')->group(function () {
            Route::get('/analytics', function () {
                    return view('analytics'); }
                );
                Route::get('/users', function () {
                    return view('users'); }
                );
                Route::get('/components', function () {
                    return view('components'); }
                );
                Route::get('/demo-components', function () {
                    return view('demo-components'); }
                );
                Route::get('/forms', function () {
                    return view('forms'); }
                );
                Route::get('/pricing', function () {
                    return view('pricing'); }
                );
            }
            );        });
