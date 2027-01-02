<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use App\Services\BerkasService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('bayar', $this->route('tagihan'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jumlah_bayar' => ['required', 'numeric', 'gt:0'],
            'tanggal_bayar' => ['required', 'date'],
            'metode' => ['required', Rule::in(Pembayaran::METODE)],
            // Penghuni wajib melampirkan bukti, kecuali membayar tunai
            'bukti_bayar' => [
                Rule::requiredIf(! $this->user()->isStaf() && $this->input('metode') !== 'tunai'),
                'nullable', ...BerkasService::ATURAN_FOTO,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return PesanValidasi::SEMUA;
    }
}
