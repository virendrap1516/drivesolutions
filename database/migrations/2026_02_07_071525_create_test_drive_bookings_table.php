<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('test_drive_bookings', function (Blueprint $table) {
            $table->id();

            // Vehicle details
            $table->string('vehicle_name');
            $table->string('vehicle_id')->nullable();
            $table->string('price')->nullable();

            // Customer details
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone');

            // Location
            $table->string('city')->nullable();
            $table->string('pincode')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Dealer details
            $table->string('dealer_name');
            $table->string('dealer_area')->nullable();
            $table->string('dealer_address')->nullable();

            // Booking schedule
            $table->date('booking_date');
            $table->string('booking_time');

            // Extra info
            $table->text('requirements')->nullable();

            // Status
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_drive_bookings');
    }
};
