<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_kasirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('dibuka_pada');
            $table->timestamp('ditutup_pada')->nullable();
            $table->decimal('modal_awal', 12, 2)->default(0);
            $table->decimal('total_tunai_sistem', 12, 2)->default(0);
            $table->decimal('kas_aktual', 12, 2)->nullable();
            $table->decimal('selisih', 12, 2)->nullable();
            $table->string('status', 20)->default('terbuka');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_kasirs');
    }
};
