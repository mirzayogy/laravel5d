<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BerkasService
{
    /** Aturan validasi untuk semua upload foto (maksimal 2 MB). */
    public const ATURAN_FOTO = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

    /**
     * Simpan di disk privat dengan nama acak. File hanya dapat dibuka lewat BerkasController.
     */
    public function simpan(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, 'local');
    }

    public function hapus(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }
}
