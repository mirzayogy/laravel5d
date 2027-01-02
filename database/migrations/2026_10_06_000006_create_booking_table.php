<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->constrained('kamar')->restrictOnDelete();
            $table->foreignId('calon_penghuni_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_masuk_rencana');
            $table->decimal('dp', 12, 2)->default(0);
            $table->string('status', 10)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
