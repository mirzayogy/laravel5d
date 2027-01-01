<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::with(['customer', 'merchant', 'items.menu'])
            ->when(! $user->isAdmin(), function ($q) use ($user) {
                if ($user->isMerchant() && $user->merchant) {
                    $q->where('merchant_id', $user->merchant->id);
                } else {
                    $q->where('user_id', $user->id);
                }
            })
            ->withStatus($request->input('status'))
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request, OrderService $orderService): JsonResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        // Delivery fee is enforced server-side for API orders
        $validated['delivery_fee'] = OrderService::DEFAULT_DELIVERY_FEE;

        $order = $orderService->createOrder($validated, $validated['items']);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Order $order): OrderResource
    {
        if ($request->user()->cannot('view', $order)) {
            abort(403, 'You are not allowed to view this order.');
        }

        $order->load(['customer', 'merchant', 'items.menu']);

        return new OrderResource($order);
    }
}
