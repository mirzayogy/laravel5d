<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_outlets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_outlet', 100);
            $table->string('tagline', 150)->nullable();
            $table->string('kota', 100);
            $table->text('alamat');
            $table->string('telepon', 30);
            $table->string('jam_operasional', 100);
            $table->decimal('biaya_antar_default', 10, 2)->default(10000);
            $table->string('catatan_nota', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_outlets');
    }
};
