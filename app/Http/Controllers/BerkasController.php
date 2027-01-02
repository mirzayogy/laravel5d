<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasController extends Controller
{
    public function profil(User $user): StreamedResponse
    {
        return $this->kirim($user->foto_profil);
    }

    public function ktp(Penghuni $penghuni): StreamedResponse
    {
        Gate::authorize('view', $penghuni);

        return $this->kirim($penghuni->foto_ktp);
    }

    public function bukti(Pembayaran $pembayaran): StreamedResponse
    {
        Gate::authorize('view', $pembayaran);

        return $this->kirim($pembayaran->bukti_bayar);
    }

    private function kirim(?string $path): StreamedResponse
    {
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }
}
