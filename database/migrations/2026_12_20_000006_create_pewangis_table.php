<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pewangis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 80)->unique();
            $table->string('aroma', 80);
            $table->decimal('biaya_tambahan', 10, 2)->default(0);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pewangis');
    }
};
