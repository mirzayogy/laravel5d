<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::with(['customer', 'merchant'])
            ->withCount('items')
            ->when($user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->search($request->input('search'))
            ->withStatus($request->input('status'))
            ->withPaymentStatus($request->input('payment_status'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $customers = User::where('role', UserRole::Customer->value)->orderBy('name')->get();
        $merchants = Merchant::when($user->isMerchant(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('store_name')
            ->get();
        $menus = Menu::available()
            ->with('merchant')
            ->when($user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->orderBy('name')
            ->get();

        return view('admin.orders.create', compact('customers', 'merchants', 'menus'));
    }

    public function store(Request $request, OrderService $orderService)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'merchant_id' => ['required', 'exists:merchants,id'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:qris,cash,transfer'],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.special_notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->user()->isMerchant()) {
            Gate::authorize('update', Merchant::findOrFail($validated['merchant_id']));
        }

        $order = $orderService->createOrder($validated, $validated['items']);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Order {$order->order_code} created successfully!");
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        $order->load(['customer', 'merchant', 'items.menu', 'review']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        Gate::authorize('update', $order);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully!');
    }

    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        $order->items()->delete();
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully!');
    }
}
