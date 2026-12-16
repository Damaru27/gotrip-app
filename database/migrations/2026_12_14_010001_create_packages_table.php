<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location');
            $table->enum('trip_type', ['Open Trip', 'Private Trip'])->default('Open Trip');
            $table->string('duration');
            $table->unsignedInteger('price');
            $table->unsignedInteger('quota')->default(20);
            $table->text('description');
            $table->text('itinerary');
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};