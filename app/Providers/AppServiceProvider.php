<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // @rupiah(650000) -> Rp 650.000
        Blade::directive('rupiah', fn (string $nilai) => "<?php echo 'Rp '.number_format((float) ($nilai), 0, ',', '.'); ?>");
    }
}
