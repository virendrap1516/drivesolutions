<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestDriveBooking;

class TestDriveBookingController extends Controller
{
    public function store(Request $request)
    {
        $booking = TestDriveBooking::create([
            'vehicle_name'   => $request->vehicle_name,
            'vehicle_id'     => $request->vehicle_id,
            'price'          => $request->price,

            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,

            'city'           => $request->city,
            'pincode'        => $request->pincode,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,

            'dealer_name'    => $request->dealer_name,
            'dealer_area'    => $request->dealer_area,
            'dealer_address' => $request->dealer_address,

            'booking_date'   => $request->booking_date,
            'booking_time'   => $request->booking_time,

            'requirements'   => $request->requirements,
            'status'         => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'booking_id' => $booking->id
        ]);
    }

    public function confirmation()
    {
        return view('confirmation');
    }

    // ✅ NEW: Cancel booking method
    public function cancel(Request $request)
    {
        $booking = TestDriveBooking::find($request->booking_id);

        if(!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        if(in_array($booking->status, ['pending','awaiting-call'])) {
            $booking->status = 'cancelled';
            $booking->save();
            return redirect()->back()->with('success', 'Booking cancelled successfully.');
        }

        return redirect()->back()->with('error', 'Cannot cancel this booking.');
    }
}