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
    Schema::create('car_unavailabilities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
        $table->foreignId('booking_id')->nullable()->constrained('bookings')->cascadeOnDelete();
        $table->date('start_date');
        $table->date('end_date');
        $table->string('reason');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_unavailabilities');
    }
};
