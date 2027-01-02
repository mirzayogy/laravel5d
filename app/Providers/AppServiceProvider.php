<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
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

        // Maksimal 5 percobaan login per menit untuk tiap email dan alamat IP
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by($request->string('email')->lower().'|'.$request->ip()));

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));

        // @rupiah(650000) -> Rp 650.000
        Blade::directive('rupiah', fn (string $nilai) => "<?php echo 'Rp '.number_format((float) ($nilai), 0, ',', '.'); ?>");
    }
}
