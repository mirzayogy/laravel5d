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
            $table->foreignId('tenant_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->foreignId('previous_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('code')->unique();
            $table->enum('rental_type', ['daily', 'monthly']);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('duration');
            $table->decimal('price_per_unit', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->dateTime('expires_at')->nullable();
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('checked_out_at')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'active', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
