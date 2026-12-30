<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $t) {
            $t->string('judul_skripsi')->nullable();
            $t->string('tahap')->nullable();
            $t->text('deskripsi')->nullable();
            $t->string('no_hp', 20)->nullable();
        });
        Schema::table('dosen', function (Blueprint $t) {
            $t->string('keahlian')->nullable();
            $t->string('ruangan')->nullable();
            $t->string('no_hp', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', fn (Blueprint $t) => $t->dropColumn(['judul_skripsi', 'tahap', 'deskripsi', 'no_hp']));
        Schema::table('dosen', fn (Blueprint $t) => $t->dropColumn(['keahlian', 'ruangan', 'no_hp']));
    }
};
