<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isMerchant = $user && $user->isMerchant();

        $merchantScope = fn ($q) => $q->when($isMerchant, fn ($m) => $m->where('user_id', $user->id));
        $orderScope = fn ($q) => $q->when($isMerchant, fn ($o) => $o->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)));

        $stats = [
            'merchants' => Merchant::tap($merchantScope)->count(),
            'menus' => Menu::when($isMerchant, fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))->count(),
            'orders' => Order::tap($orderScope)->count(),
            'reviews' => Review::when($isMerchant, fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))->count(),
        ];

        $recentOrders = Order::with(['customer', 'merchant'])
            ->tap($orderScope)
            ->latest()
            ->take(5)
            ->get();

        $merchantStats = Merchant::tap($merchantScope)
            ->withSum([
                'orders as total_revenue' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value),
            ], 'total_amount')
            ->orderByDesc('total_revenue')
            ->get();

        $statusKeys = array_map(fn (OrderStatus $s) => $s->value, OrderStatus::cases());
        $statusCounts = collect($statusKeys)->map(
            fn (string $status) => Order::tap($orderScope)->where('status', $status)->count()
        )->values();

        $charts = [
            'merchantLabels' => $merchantStats->pluck('store_name')->values(),
            'merchantRevenue' => $merchantStats->map(fn ($m) => (float) ($m->total_revenue ?? 0))->values(),
            'statusLabels' => collect($statusKeys)->map(fn (string $s) => ucfirst($s))->values(),
            'statusCounts' => $statusCounts,
        ];

        return view('admin.dashboard', compact('stats', 'recentOrders', 'charts'));
    }
}
