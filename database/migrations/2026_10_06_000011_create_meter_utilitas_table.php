<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meter_utilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->constrained('kamar')->restrictOnDelete();
            $table->string('jenis', 10);
            $table->string('periode', 7);
            $table->decimal('meter_awal', 10, 2);
            $table->decimal('meter_akhir', 10, 2);
            $table->decimal('tarif_per_unit', 10, 2);
            $table->timestamps();
            $table->unique(['kamar_id', 'jenis', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meter_utilitas');
    }
};
