<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spipu\Html2Pdf\Html2Pdf;

class ReportController extends Controller
{
    public function ordersPdf(Request $request): Response
    {
        $user = $request->user();

        $orders = Order::with(['customer', 'merchant', 'items'])
            ->when($user && $user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->search($request->input('search'))
            ->withStatus($request->input('status'))
            ->withPaymentStatus($request->input('payment_status'))
            ->latest()
            ->get();

        $totalRevenue = $orders
            ->filter(fn (Order $o) => ($o->status instanceof OrderStatus ? $o->status->value : $o->status) !== OrderStatus::Cancelled->value)
            ->sum('total_amount');

        $html = view('admin.reports.orders_pdf', compact('orders', 'totalRevenue'))->render();

        return $this->streamPdf($html, 'lokalbites-orders-report.pdf', 'L');
    }

    public function menusPdf(Request $request): Response
    {
        $user = $request->user();

        $menus = Menu::with(['merchant', 'category', 'tags'])
            ->when($user && $user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->orderBy('name')
            ->get();

        $html = view('admin.reports.menus_pdf', compact('menus'))->render();

        return $this->streamPdf($html, 'lokalbites-menus-report.pdf', 'P');
    }

    public function recap(Request $request)
    {
        $user = $request->user();
        $isMerchant = $user && $user->isMerchant();

        $merchantStats = Merchant::when($isMerchant, fn ($q) => $q->where('user_id', $user->id))
            ->withCount([
                'menus',
                'orders' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value),
                'reviews',
            ])
            ->withSum([
                'orders as total_revenue' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value),
            ], 'total_amount')
            ->withAvg('reviews as avg_rating', 'rating')
            ->orderByDesc('total_revenue')
            ->get();

        $baseOrders = Order::when($isMerchant, fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->where('status', '!=', OrderStatus::Cancelled->value);

        $summary = [
            'total_orders' => (clone $baseOrders)->count(),
            'total_revenue' => (float) (clone $baseOrders)->sum('total_amount'),
            'paid_revenue' => (float) (clone $baseOrders)->where('payment_status', PaymentStatus::Paid->value)->sum('total_amount'),
            'avg_order_value' => (float) ((clone $baseOrders)->avg('total_amount') ?? 0),
        ];

        $chartLabels = $merchantStats->pluck('store_name')->values();
        $chartRevenue = $merchantStats->map(fn ($m) => (float) ($m->total_revenue ?? 0))->values();
        $chartOrders = $merchantStats->pluck('orders_count')->values();

        return view('admin.reports.recap', compact(
            'merchantStats',
            'summary',
            'chartLabels',
            'chartRevenue',
            'chartOrders'
        ));
    }

    public function recapPdf(Request $request): Response
    {
        $user = $request->user();
        $isMerchant = $user && $user->isMerchant();

        $merchantStats = Merchant::when($isMerchant, fn ($q) => $q->where('user_id', $user->id))
            ->withCount([
                'menus',
                'orders' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value),
                'reviews',
            ])
            ->withSum([
                'orders as total_revenue' => fn ($q) => $q->where('status', '!=', OrderStatus::Cancelled->value),
            ], 'total_amount')
            ->withAvg('reviews as avg_rating', 'rating')
            ->orderByDesc('total_revenue')
            ->get();

        $html = view('admin.reports.recap_pdf', compact('merchantStats'))->render();

        return $this->streamPdf($html, 'lokalbites-recap-report.pdf', 'L');
    }

    protected function streamPdf(string $html, string $filename, string $orientation = 'P'): Response
    {
        $html2pdf = new Html2Pdf($orientation, 'A4', 'en', true, 'UTF-8', [10, 10, 10, 10]);
        $html2pdf->setDefaultFont('helvetica');
        $html2pdf->writeHTML($html);
        $content = $html2pdf->output($filename, 'S');

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
