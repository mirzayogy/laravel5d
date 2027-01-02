<?php

namespace App\Http\Requests;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        $kamar = $this->route('kamar');

        return $kamar ? $this->user()->can('update', $kamar) : $this->user()->isStaf();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kamar = $this->route('kamar');

        return [
            'tipe_kamar_id' => ['required', Rule::in(TipeKamar::untuk($this->user())->pluck('id'))],
            'nomor_kamar' => [
                'required', 'string', 'max:10',
                Rule::unique('kamar')
                    ->where('kos_id', TipeKamar::find($this->input('tipe_kamar_id'))?->kos_id)
                    ->ignore($kamar),
            ],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', Rule::in(($kamar ?? new Kamar)->pilihanStatus())],
            'fasilitas' => ['array'],
            'fasilitas.*' => ['exists:fasilitas,id'],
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
