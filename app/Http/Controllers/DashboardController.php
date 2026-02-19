<?php

namespace App\Http\Controllers;

use App\Models\TestDriveBooking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ Google login
        if (Auth::check()) {
            $user = Auth::user();

            $bookings = TestDriveBooking::where('customer_email', $user->email)
                ->latest()
                ->get();

            return view('dashboard', compact('bookings'));
        }

        // ✅ Phone login
        if (session()->has('phone')) {
            $bookings = TestDriveBooking::where('customer_phone', session('phone'))
                ->latest()
                ->get();

            return view('dashboard', compact('bookings'));
        }

        return redirect()->route('login');
    }

    public function cancel($id)
    {
        $booking = TestDriveBooking::findOrFail($id);

        // ✅ Google user
        if (Auth::check()) {
            if ($booking->customer_email !== Auth::user()->email) {
                abort(403);
            }
        }
        // ✅ Phone user
        elseif (session()->has('phone')) {
            if ($booking->customer_phone !== session('phone')) {
                abort(403);
            }
        } else {
            return redirect('/login');
        }

        $booking->status = 'cancelled';
        $booking->save();

        return redirect()->back()->with('success', 'Booking cancelled successfully.');
    }
}
