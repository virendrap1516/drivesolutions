<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

// 2. Authentication Routes
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

// 3. User Dashboard & Profile
Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/profile', 'profile')->name('profile');
Route::view('/settings', 'settings')->name('settings');

// 4. Search & Discovery
Route::view('/searching', 'searching')->name('searching');
Route::view('/results', 'results')->name('results');

// 5. Booking & Post-Booking
Route::view('/booking', 'booking')->name('booking');
Route::view('/confirmation', 'confirmation')->name('confirmation');
Route::view('/reschedule', 'reschedule')->name('reschedule');

// 6. Support & Business
Route::view('/partner', 'partner')->name('partner');
Route::view('/complaint', 'complaint')->name('complaint');