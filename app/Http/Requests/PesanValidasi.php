<?php

namespace App\Http\Requests;

class PesanValidasi
{
    /** Pesan validasi berbahasa Indonesia untuk semua form dan API. */
    public const SEMUA = [
        'required' => ':Attribute wajib diisi.',
        'exists' => ':Attribute yang dipilih tidak ditemukan.',
        'unique' => ':Attribute sudah dipakai.',
        'in' => ':Attribute tidak valid.',
        'numeric' => ':Attribute harus berupa angka.',
        'integer' => ':Attribute harus berupa bilangan bulat.',
        'email' => ':Attribute tidak valid.',
        'date' => ':Attribute harus berupa tanggal.',
        'digits' => ':Attribute harus :digits digit angka.',
        'required_with' => ':Attribute wajib diisi untuk mengganti password.',
        'current_password' => ':Attribute salah.',
        'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        'after' => ':Attribute harus setelah :date.',
        'date_format' => ':Attribute harus berformat tahun-bulan, contoh 2026-10.',
        'declined_if' => ':Attribute hanya untuk sewa bulanan atau tahunan.',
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
}
