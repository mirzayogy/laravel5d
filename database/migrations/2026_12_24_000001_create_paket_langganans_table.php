<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_langganans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_paket', 20)->unique();
            $table->string('nama', 100);
            $table->decimal('kuota_kg', 8, 2);
            $table->unsignedSmallInteger('masa_aktif_hari');
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_langganans');
    }
};
