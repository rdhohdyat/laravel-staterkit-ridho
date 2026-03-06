<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/analytics', function () {
    return view('analytics');
});

Route::get('/components', function () {
    return view('components');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/forms', function () {
    return view('forms');
});

Route::get('/login', function () {
    return view('pages.auth.login');
});

Route::get('/orders', function () {
    return view('orders');
});

Route::get('/pricing', function () {
    return view('pricing');
});

Route::get('/register', function () {
    return view('pages.auth.register');
});

Route::get('/settings', function () {
    return view('settings');
});

Route::get('/users', function () {
    return view('users');
});

Route::get('/demo-components', function () {
    return view('demo-components');
});
