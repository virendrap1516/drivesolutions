<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// 2. Authentication Routes
Route::view('/login', 'login');
Route::view('/register', 'register');

// 3. User Dashboard & Profile
Route::view('/dashboard', 'dashboard');
Route::view('/profile', 'profile');
Route::view('/settings', 'settings');

// 4. Search & Discovery
Route::view('/searching', 'searching');
Route::view('/results', 'results');

// 5. Booking & Post-Booking
Route::view('/booking', 'booking');
Route::view('/confirmation', 'confirmation');
Route::view('/reschedule', 'reschedule');

// 6. Support & Business
Route::view('/partner', 'partner');
Route::view('/complaint', 'complaint');