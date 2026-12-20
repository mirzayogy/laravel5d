<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tugas harian toko: pesanan kedaluwarsa, pesanan terkirim, dan stok menipis
Schedule::command('toko:daily')->daily();
