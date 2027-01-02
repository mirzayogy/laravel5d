<?php

namespace App\Policies;

use App\Models\Tagihan;
use App\Models\User;

class TagihanPolicy extends DataKosPolicy
{
    /**
     * Penghuni membayar tagihannya sendiri, staf mencatat pembayaran di kosnya.
     */
    public function bayar(User $user, Tagihan $tagihan): bool
    {
        return $this->view($user, $tagihan);
    }
}
