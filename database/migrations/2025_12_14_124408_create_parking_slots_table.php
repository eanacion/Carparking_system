<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('parking_slots', function (Blueprint $table) {
            $table->id();
            $table->string('location')->unique();   // UNIQUE REQUIRED
            $table->string('type')->default('Regular');
            $table->integer('capacity')->default(1);
            $table->enum('status', ['available', 'maintenance', 'unavailable'])
          ->default('available');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('parking_slots');
    }
};
