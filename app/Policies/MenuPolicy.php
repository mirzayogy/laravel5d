<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Menu $menu): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isMerchant();
    }

    public function update(User $user, Menu $menu): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isMerchant() && $menu->merchant && $menu->merchant->user_id === $user->id;
    }

    public function delete(User $user, Menu $menu): bool
    {
        return $this->update($user, $menu);
    }
}
