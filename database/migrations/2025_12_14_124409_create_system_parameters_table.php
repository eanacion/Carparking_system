<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('system_parameters', function (Blueprint $table) {
        $table->id();
        $table->unsignedInteger('max_reservation_hours')->default(8);
        $table->unsignedInteger('max_active_reservations_per_user')->default(1);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('system_parameters');
}

};
