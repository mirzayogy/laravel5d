<?php

return [

    /*
    | Denda keterlambatan (rupiah) untuk pembayaran sewa yang melewati jatuh tempo.
    */
    'late_fee' => (int) env('KOST_LATE_FEE', 50000),

    /*
    | Batas waktu (jam) pembayaran booking berstatus pending sebelum dibatalkan otomatis.
    */
    'pending_expire_hours' => (int) env('KOST_PENDING_EXPIRE_HOURS', 24),

    /*
    | Deposit sewa bulanan, dihitung dalam kelipatan harga sewa satu bulan.
    */
    'deposit_months' => (int) env('KOST_DEPOSIT_MONTHS', 1),

];
