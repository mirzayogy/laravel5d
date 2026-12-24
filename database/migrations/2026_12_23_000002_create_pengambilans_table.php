<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengambilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->unique()->constrained('transaksis')->cascadeOnDelete();
            $table->string('kode_rak', 20);
            $table->date('tanggal_slot');
            $table->enum('sesi_slot', ['pagi', 'siang', 'sore']);
            $table->string('nama_pengambil', 120)->nullable();
            $table->enum('status', ['menunggu', 'terjadwal', 'diambil', 'lewat_jadwal'])->default('terjadwal');
            $table->timestamp('waktu_diambil')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengambilans');
    }
};
