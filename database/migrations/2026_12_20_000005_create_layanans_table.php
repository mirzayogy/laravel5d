<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_layanan_id')->constrained('kategori_layanans')->restrictOnDelete();
            $table->string('kode_layanan', 20)->unique();
            $table->string('nama_layanan', 100);
            $table->string('satuan', 20)->default('kg');
            $table->decimal('harga', 12, 2);
            $table->unsignedTinyInteger('estimasi_hari')->default(2);
            $table->boolean('is_aktif')->default(true);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
