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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->date('departure_date');
            $table->unsignedInteger('participants_count');
            $table->string('leader_name');
            $table->string('identity_number');
            $table->json('addons')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_price');
            $table->string('payment_method');
            $table->string('sender_name')->nullable();
            $table->string('payment_proof')->nullable();
            $table->enum('status', [
                'pending_payment',
                'waiting_verification',
                'confirmed',
                'completed',
                'cancelled',
            ])->default('pending_payment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};