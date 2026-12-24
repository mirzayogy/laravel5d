<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama', 100);
            $table->string('tipe', 20)->default('persen');
            $table->decimal('nilai', 12, 2);
            $table->decimal('min_transaksi', 12, 2)->default(0);
            $table->unsignedInteger('kuota')->nullable();
            $table->unsignedInteger('terpakai')->default(0);
            $table->date('berlaku_mulai');
            $table->date('berlaku_hingga');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->foreignId('promo_id')->nullable()->after('pewangi_id')->constrained('promos')->nullOnDelete();
            $table->decimal('diskon_promo', 12, 2)->default(0)->after('diskon');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promo_id');
            $table->dropColumn('diskon_promo');
        });

        Schema::dropIfExists('promos');
    }
};
