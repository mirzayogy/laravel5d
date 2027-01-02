<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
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
