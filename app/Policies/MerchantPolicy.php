<?php

namespace App\Policies;

use App\Models\Merchant;
use App\Models\User;

class MerchantPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Merchant $merchant): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Merchant $merchant): bool
    {
        return $user->isAdmin() || ($user->isMerchant() && $merchant->user_id === $user->id);
    }

    public function delete(User $user, Merchant $merchant): bool
    {
        return $user->isAdmin();
    }
}
