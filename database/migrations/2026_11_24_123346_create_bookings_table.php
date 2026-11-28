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
            $table->string('reference')->unique()->nullable();
            $table->foreignId('car_id')->constrained('cars')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('pickup_location')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->decimal('daily_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->decimal('deposit_amount', 10, 2)->default(0);
            $table->string('cin_image')->nullable();
            $table->string('permis_image')->nullable();
            $table->string('deposit_receipt')->nullable();
            $table->enum('status', ['awaiting_deposit', 'pending', 'confirmed', 'rejected', 'cancelled', 'completed'])->default('awaiting_deposit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};