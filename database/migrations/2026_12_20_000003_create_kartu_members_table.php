<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kartu_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->unique()->constrained('pelanggans')->cascadeOnDelete();
            $table->string('nomor_kartu', 30)->unique();
            $table->string('level', 20)->default('reguler');
            $table->unsignedInteger('poin')->default(0);
            $table->unsignedTinyInteger('diskon_persen')->default(0);
            $table->date('berlaku_hingga')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_members');
    }
};
