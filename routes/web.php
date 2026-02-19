<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestDriveBookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisterController;
// use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\GoogleController;


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.phone');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// REGISTER
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

/*
|--------------------------------------------------------------------------
| Dashboard (Phone session based)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Route::get('/dashboard', [DashboardController::class, 'index'])
//     ->name('dashboard');



/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/
Route::view('/profile', 'profile')->name('profile');
Route::view('/settings', 'settings')->name('settings');

/*
|--------------------------------------------------------------------------
| Search & Discovery
|--------------------------------------------------------------------------
*/
Route::view('/searching', 'searching')->name('searching');
Route::view('/results', 'results')->name('results');

/*
|--------------------------------------------------------------------------
| Booking Flow
|--------------------------------------------------------------------------
*/
Route::view('/booking', 'booking')->name('booking');
Route::get('/confirmation', [TestDriveBookingController::class, 'confirmation'])
    ->name('confirmation');
Route::view('/reschedule', 'reschedule')->name('reschedule');


/*
|--------------------------------------------------------------------------
| Support & Business
|--------------------------------------------------------------------------
*/
Route::view('/partner', 'partner')->name('partner');
Route::view('/complaint', 'complaint')->name('complaint');

/*
|--------------------------------------------------------------------------
| Test Drive Booking
|--------------------------------------------------------------------------
*/
Route::post('/test-drive-book', [TestDriveBookingController::class, 'store'])
    ->name('testdrive.store');

Route::post('/cancel-booking', [TestDriveBookingController::class, 'cancel'])
    ->name('booking.cancel');


  Route::middleware(['web'])->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);


