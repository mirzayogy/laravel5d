<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['dosen', 'mahasiswa'] as $tabel) {
            Schema::table($tabel, fn (Blueprint $t) => $t->foreignId('prodi_id')->nullable()->constrained('prodi')->nullOnDelete());
        }
        Schema::table('users', fn (Blueprint $t) => $t->timestamp('last_login_at')->nullable());
    }
};
