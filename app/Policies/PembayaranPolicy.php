<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function view(User $user, Pembayaran $pembayaran): bool
    {
        return $user->can('view', $pembayaran->tagihan);
    }

    public function verifikasi(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isStaf() && $this->view($user, $pembayaran);
    }
}
