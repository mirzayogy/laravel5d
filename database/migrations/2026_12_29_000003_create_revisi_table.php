<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->unique()->constrained('booking')->cascadeOnDelete();
            $t->text('catatan');
            $t->string('status', 10);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisi');
    }
};
