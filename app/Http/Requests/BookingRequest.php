<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Booking::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kamar_id' => ['required', Rule::exists('kamar', 'id')],
            'tanggal_masuk_rencana' => ['required', 'date', 'after_or_equal:today'],
            'dp' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [...PesanValidasi::SEMUA, 'after_or_equal' => ':Attribute tidak boleh sebelum hari ini.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['kamar_id' => 'kamar', 'dp' => 'DP'];
    }
}
