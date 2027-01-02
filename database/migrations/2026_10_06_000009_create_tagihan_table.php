<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained('sewa')->restrictOnDelete();
            $table->string('kode_tagihan', 30)->unique();
            $table->string('jenis', 10);
            $table->string('periode', 7);
            $table->decimal('jumlah', 12, 2);
            $table->date('jatuh_tempo');
            $table->string('status', 15)->default('belum_bayar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
