<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', fn (Blueprint $t) => $t->string('kode_bayar', 12)->nullable()->unique());
    }

    public function down(): void
    {
        Schema::table('mahasiswa', fn (Blueprint $t) => $t->dropColumn('kode_bayar'));
    }
};
