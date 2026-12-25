<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'incident_date' => ['nullable', 'date', 'before_or_equal:today'],
            'is_anonymous' => ['boolean'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Pelapor hanya dipilih saat membuat laporan baru
        if ($this->isMethod('post')) {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Pelapor wajib dipilih.',
            'user_id.exists' => 'Pelapor tidak valid.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'title.required' => 'Judul pengaduan wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'description.required' => 'Deskripsi pengaduan wajib diisi.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'incident_date.date' => 'Tanggal kejadian tidak valid.',
            'incident_date.before_or_equal' => 'Tanggal kejadian tidak boleh melewati hari ini.',
            'attachments.max' => 'Maksimal 3 foto per pengaduan.',
            'attachments.*.image' => 'Lampiran harus berupa gambar.',
            'attachments.*.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'attachments.*.max' => 'Ukuran tiap foto maksimal 2 MB.',
            'attachments.*.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}