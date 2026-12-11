<?php

use Illuminate\Support\Facades\Schedule;

// Dijalankan setiap hari oleh scheduler: `php artisan schedule:work` (lokal) atau cron `schedule:run` (server).
Schedule::command('kost:daily')->daily();
