<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('room_number');
            $table->unsignedSmallInteger('floor')->default(1);
            $table->decimal('size_m2', 6, 2);
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('price_per_month', 12, 2);
            $table->enum('status', ['available', 'maintenance'])->default('available');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['property_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
