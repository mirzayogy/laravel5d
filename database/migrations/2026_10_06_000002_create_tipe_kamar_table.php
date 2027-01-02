<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos')->restrictOnDelete();
            $table->string('nama_tipe', 50);
            $table->decimal('harga_bulanan', 12, 2);
            $table->decimal('harga_harian', 12, 2)->nullable();
            $table->decimal('deposit', 12, 2)->default(0);
            $table->unsignedSmallInteger('luas_m2')->nullable();
            $table->timestamps();
            $table->unique(['kos_id', 'nama_tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_kamar');
    }
};
