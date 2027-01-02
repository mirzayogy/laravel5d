<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained('kos')->restrictOnDelete();
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->restrictOnDelete();
            $table->string('nomor_kamar', 10);
            $table->unsignedTinyInteger('lantai')->default(1);
            $table->string('status', 15)->default('kosong');
            $table->timestamps();
            $table->unique(['kos_id', 'nomor_kamar']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
