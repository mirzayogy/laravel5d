<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Pemilik mengelola akunnya sendiri dan akun pengelola, bukan akun pemilik lain.
     * Akun penghuni dikelola lewat menu Penghuni.
     */
    public function update(User $user, User $target): bool
    {
        return $user->role === 'pemilik' && ($target->is($user) || $target->role === 'pengelola');
    }

    public function delete(User $user, User $target): bool
    {
        return $user->role === 'pemilik' && $target->role === 'pengelola';
    }
}
