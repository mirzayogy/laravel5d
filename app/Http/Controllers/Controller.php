<?php

namespace App\Http\Controllers;

use App\Http\Requests\PesanValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /** @var array<string, string> */
    protected array $pesan = PesanValidasi::SEMUA;

    /**
     * Hapus data, atau tampilkan pesan bila masih dipakai tabel lain.
     */
    protected function hapus(Model $model, string $rute, string $nama): RedirectResponse
    {
        try {
            $model->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23xxx = pelanggaran foreign key
            if (! str_starts_with((string) $e->getCode(), '23')) {
                throw $e;
            }

            return redirect()->route($rute)->with('error', "{$nama} tidak dapat dihapus karena masih dipakai data lain.");
        }

        return redirect()->route($rute)->with('success', "{$nama} berhasil dihapus.");
    }
}
