<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_nota', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('pewangi_id')->nullable()->constrained('pewangis')->restrictOnDelete();
            $table->date('tgl_masuk');
            $table->date('tgl_estimasi_selesai');
            $table->date('tgl_diambil')->nullable();
            $table->string('status', 20)->default('diterima');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('biaya_antar', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
