<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poin_mutasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_member_id')->constrained('kartu_members')->cascadeOnDelete();
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksis')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('jenis', ['perolehan', 'penukaran', 'penyesuaian']);
            $table->integer('poin');
            $table->integer('saldo_setelah');
            $table->string('keterangan', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poin_mutasis');
    }
};
