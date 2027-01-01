<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Merchant = 'merchant';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Merchant => 'Merchant Owner',
            self::Customer => 'Customer',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'text-bg-danger',
            self::Merchant => 'text-bg-primary',
            self::Customer => 'text-bg-secondary',
        };
    }
}
