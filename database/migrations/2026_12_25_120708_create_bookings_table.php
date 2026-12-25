<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('booking_type');
            $table->enum('service_type', ['car', 'bus']);
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();
            $table->foreignId('schedule_id')
                ->nullable()
                ->constrained('schedules')
                ->nullOnDelete();
            $table->foreignId('route_id')
                ->nullable()
                ->constrained('routes')
                ->nullOnDelete();
            $table->string('customer_name');
            $table->string('id_card_number');
            $table->string('whatsapp_number');
            $table->string('email')->nullable();
            $table->string('pickup_location')->nullable();
            $table->string('dropoff_location')->nullable();
            $table->date('rental_start_date');
            $table->date('rental_end_date')->nullable();
            $table->unsignedInteger('total_passengers')->default(1);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->enum('booking_status', ['pending', 'confirmed', 'cancelled', 'expired'])->default('pending');
            $table->enum('trip_status', ['not_started', 'ongoing', 'completed', 'cancelled'])->default('not_started');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
