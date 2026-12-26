<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->start_time) && preg_match('/^\d{2}:\d{2}:00$/', $this->start_time) === 1) {
            $this->merge([
                'start_time' => substr($this->start_time, 0, 5),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'court_id' => ['required', 'integer', 'exists:courts,id'],
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1', 'max:24'],
            'payment_option' => ['required', 'string', 'in:full_online,onsite'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
