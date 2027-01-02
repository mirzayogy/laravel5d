<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Aturan umum: data hanya dapat dibuka bila termasuk scope untuk() milik pengguna,
 * dan hanya staf yang dapat mengubahnya.
 */
abstract class DataKosPolicy
{
    public function view(User $user, Model $data): bool
    {
        return $data->newQuery()->untuk($user)->whereKey($data->getKey())->exists();
    }

    public function update(User $user, Model $data): bool
    {
        return $user->isStaf() && $this->view($user, $data);
    }

    public function delete(User $user, Model $data): bool
    {
        return $this->update($user, $data);
    }
}
