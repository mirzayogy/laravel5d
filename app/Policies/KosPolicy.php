<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class KosPolicy extends DataKosPolicy
{
    /**
     * Pengelola boleh mengubah data kos, tetapi hanya pemilik yang boleh menghapusnya.
     */
    public function delete(User $user, Model $data): bool
    {
        return $user->role === 'pemilik' && $this->view($user, $data);
    }
}
