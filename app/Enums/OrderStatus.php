<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Delivered => 'text-bg-success',
            self::Confirmed => 'text-bg-info',
            self::Processing => 'text-bg-warning',
            self::Cancelled => 'text-bg-danger',
            self::Pending => 'text-bg-secondary',
        };
    }
}
