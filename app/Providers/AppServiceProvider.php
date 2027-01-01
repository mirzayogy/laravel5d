<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Policies\MenuPolicy;
use App\Policies\MerchantPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Menu::class, MenuPolicy::class);
        Gate::policy(Merchant::class, MerchantPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
    }
}
