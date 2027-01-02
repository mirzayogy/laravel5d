<?php

use App\Models\Tagihan;
use App\Services\TagihanService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tagihan:perbarui-status', function (TagihanService $tagihanService) {
    Tagihan::whereIn('status', ['belum_bayar', 'sebagian'])
        ->whereDate('jatuh_tempo', '<', today())
        ->eachById(fn (Tagihan $tagihan) => $tagihanService->perbaruiStatus($tagihan));
})->purpose('Tandai tagihan yang melewati jatuh tempo sebagai terlambat')->daily();
