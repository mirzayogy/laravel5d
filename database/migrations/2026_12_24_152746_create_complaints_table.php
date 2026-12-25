<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('category_id')->constrained('categories');
            $table->string('ticket_code', 20)->unique();
            $table->string('title', 200);
            $table->text('description');
            $table->string('location')->nullable();
            $table->date('incident_date')->nullable();
            $table->enum('status', ['diterima', 'diproses', 'selesai'])
                  ->default('diterima')
                  ->index();
            $table->boolean('is_anonymous')->default(false);
            $table->foreignId('handled_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};