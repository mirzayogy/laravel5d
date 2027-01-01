<?php

namespace App\Http\Resources;

use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_code' => $this->order_code,
            'total_amount' => (float) $this->total_amount,
            'delivery_fee' => (float) $this->delivery_fee,
            'status' => $this->status instanceof BackedEnum ? $this->status->value : $this->status,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status instanceof BackedEnum ? $this->payment_status->value : $this->payment_status,
            'delivery_address' => $this->delivery_address,
            'notes' => $this->notes,
            'customer' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'email' => $this->customer->email,
            ]),
            'merchant' => $this->whenLoaded('merchant', fn () => [
                'id' => $this->merchant->id,
                'store_name' => $this->merchant->store_name,
            ]),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'menu_id' => $item->menu_id,
                'menu_name' => $item->menu?->name,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'subtotal' => (float) $item->subtotal,
                'special_notes' => $item->special_notes,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
