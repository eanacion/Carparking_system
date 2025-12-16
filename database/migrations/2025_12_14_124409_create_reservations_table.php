<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id(); // reservation_id

            // Link to user (driver) who owns the reservation
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Link to parking slot
            $table->foreignId('parking_slot_id')
                  ->constrained('parking_slots')
                  ->cascadeOnDelete();

            // Date and time range
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');

            // Status: pending, confirmed, cancelled, completed
            $table->string('status')->default('pending');

            // Who created this reservation (user or admin)
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Keep cancelled reservations for record‑keeping
            $table->timestamp('cancelled_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
