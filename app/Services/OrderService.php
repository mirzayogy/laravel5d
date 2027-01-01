<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public const DEFAULT_DELIVERY_FEE = 10000.0;

    /**
     * Generate a unique sequential order code (e.g. LB-20270101-0001).
     */
    public function generateOrderCode(): string
    {
        $prefix = 'LB-' . now()->format('Ymd') . '-';
        $lastOrder = Order::where('order_code', 'like', $prefix . '%')
            ->orderByDesc('order_code')
            ->lockForUpdate()
            ->first();

        $nextNumber = 1;
        if ($lastOrder) {
            $suffix = (int) substr($lastOrder->order_code, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create a master-detail order inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, array{menu_id:int, quantity:int, special_notes?:string|null}>  $items
     */
    public function createOrder(array $data, array $items): Order
    {
        return DB::transaction(function () use ($data, $items) {
            $merchant = Merchant::findOrFail($data['merchant_id']);

            if (! $merchant->is_open) {
                throw ValidationException::withMessages([
                    'merchant_id' => 'This merchant is currently closed and cannot accept orders.',
                ]);
            }

            $deliveryFee = array_key_exists('delivery_fee', $data) && $data['delivery_fee'] !== null
                ? (float) $data['delivery_fee']
                : self::DEFAULT_DELIVERY_FEE;

            $itemsTotal = 0.0;
            $preparedByMenu = [];

            foreach ($items as $index => $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                if ((int) $menu->merchant_id !== (int) $merchant->id) {
                    throw ValidationException::withMessages([
                        "items.{$index}.menu_id" => "Menu '{$menu->name}' does not belong to the selected merchant.",
                    ]);
                }

                if (! $menu->is_available) {
                    throw ValidationException::withMessages([
                        "items.{$index}.menu_id" => "Menu '{$menu->name}' is currently unavailable.",
                    ]);
                }

                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $menu->price;
                $notes = trim((string) ($item['special_notes'] ?? ''));

                // Merge duplicate menu items into a single line item
                if (isset($preparedByMenu[$menu->id])) {
                    $preparedByMenu[$menu->id]['quantity'] += $quantity;
                    $preparedByMenu[$menu->id]['subtotal'] = $preparedByMenu[$menu->id]['quantity'] * $unitPrice;
                    if ($notes !== '') {
                        $existing = $preparedByMenu[$menu->id]['special_notes'];
                        $preparedByMenu[$menu->id]['special_notes'] = $existing ? "{$existing}; {$notes}" : $notes;
                    }
                } else {
                    $preparedByMenu[$menu->id] = [
                        'menu_id' => $menu->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $unitPrice * $quantity,
                        'special_notes' => $notes !== '' ? $notes : null,
                    ];
                }
            }

            foreach ($preparedByMenu as $prepared) {
                $itemsTotal += $prepared['subtotal'];
            }

            $order = Order::create([
                'order_code' => $this->generateOrderCode(),
                'user_id' => $data['user_id'],
                'merchant_id' => $merchant->id,
                'total_amount' => $itemsTotal + $deliveryFee,
                'delivery_fee' => $deliveryFee,
                'status' => $data['status'] ?? OrderStatus::Pending->value,
                'delivery_address' => $data['delivery_address'],
                'payment_method' => $data['payment_method'] ?? 'qris',
                'payment_status' => $data['payment_status'] ?? PaymentStatus::Unpaid->value,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($preparedByMenu as $prepared) {
                $order->items()->create($prepared);
            }

            return $order->load(['customer', 'merchant', 'items.menu']);
        });
    }
}
