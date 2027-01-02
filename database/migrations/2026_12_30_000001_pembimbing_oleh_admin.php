<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('jadwal_praktikum');
        if (Schema::hasColumn('mahasiswa', 'semester')) {
            Schema::table('mahasiswa', fn (Blueprint $t) => $t->dropColumn('semester'));
        }
        Schema::table('mahasiswa', fn (Blueprint $t) => $t->unsignedBigInteger('dosen_id')->nullable()->change());
    }
};
