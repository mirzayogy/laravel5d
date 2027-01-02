<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Pesan validasi berbahasa Indonesia untuk semua form.
     *
     * @var array<string, string>
     */
    protected array $pesan = [
        'required' => ':Attribute wajib diisi.',
        'exists' => ':Attribute yang dipilih tidak ditemukan.',
        'unique' => ':Attribute sudah dipakai.',
        'in' => ':Attribute tidak valid.',
        'numeric' => ':Attribute harus berupa angka.',
        'integer' => ':Attribute harus berupa bilangan bulat.',
        'email' => ':Attribute tidak valid.',
        'date' => ':Attribute harus berupa tanggal.',
        'digits' => ':Attribute harus :digits digit angka.',
        'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        'after' => ':Attribute harus setelah :date.',
        'date_format' => ':Attribute harus berformat tahun-bulan, contoh 2026-10.',
        'image' => ':Attribute harus berupa gambar.',
        'mimes' => ':Attribute harus berformat :values.',
        'uploaded' => ':Attribute gagal diunggah.',
        'max.string' => ':Attribute maksimal :max karakter.',
        'max.numeric' => ':Attribute maksimal :max.',
        'max.file' => ':Attribute maksimal :max KB.',
        'min.string' => ':Attribute minimal :min karakter.',
        'min.numeric' => ':Attribute minimal :min.',
        'min.array' => ':Attribute minimal :min baris.',
        'gt.numeric' => ':Attribute harus lebih dari :value.',
    ];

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
