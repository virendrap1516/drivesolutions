<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestDriveBooking extends Model
{
    use HasFactory;

    protected $table = 'test_drive_bookings';

    protected $fillable = [
        'vehicle_name',
        'vehicle_id',
        'price',

        'customer_name',
        'customer_email',
        'customer_phone',

        'city',
        'pincode',
        'latitude',
        'longitude',

        'dealer_name',
        'dealer_area',
        'dealer_address',

        'booking_date',
        'booking_time',

        'requirements',
        'status'
    ];
}
