<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('users')->restrictOnDelete();
            $table->string('nama_kos', 100);
            $table->string('alamat');
            $table->string('kota', 50);
            $table->string('jenis', 10);
            $table->text('peraturan')->nullable();
            $table->string('no_rekening', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
