<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestDriveBookingController;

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

Route::post('/test-drive-book', [TestDriveBookingController::class, 'store'])
    ->name('testdrive.store');

Route::get('/confirmation', [TestDriveBookingController::class, 'confirmation'])
    ->name('confirmation');