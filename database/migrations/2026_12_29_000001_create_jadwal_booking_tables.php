<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('foto')->nullable());

        Schema::create('jadwal', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $t->date('tanggal');
            $t->time('jam_mulai');
            $t->time('jam_selesai');
            $t->unsignedInteger('kuota');
            $t->timestamps();
        });

        Schema::create('booking', function (Blueprint $t) {
            $t->id();
            $t->foreignId('jadwal_id')->constrained('jadwal')->cascadeOnDelete();
            $t->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $t->string('topik');
            $t->string('mode', 10);
            $t->string('file')->nullable();
            $t->string('status', 15)->default('menunggu');
            $t->string('alasan')->nullable();
            $t->unsignedInteger('nomor_antrean')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
        Schema::dropIfExists('jadwal');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('foto'));
    }
};
