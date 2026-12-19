<?php

namespace App\Services;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    /**
     * Simpan satu foto untuk model apa pun yang memiliki relasi images().
     * Foto pertama otomatis menjadi cover.
     */
    public function upload(Model $model, UploadedFile $file, string $folder): Image
    {
        $path = $file->store($folder, 'public');
        $jadiCover = ! $model->images()->exists();

        return $model->images()->create([
            'path' => $path,
            'is_cover' => $jadiCover,
        ]);
    }

    public function setCover(Image $image): void
    {
        DB::transaction(function () use ($image) {
            $image->imageable->images()->update(['is_cover' => false]);
            $image->update(['is_cover' => true]);
        });
    }

    public function delete(Image $image): void
    {
        $model = $image->imageable;
        $adalahCover = $image->is_cover;

        Storage::disk('public')->delete($image->path);
        $image->delete();

        // Jika cover dihapus, foto berikutnya menjadi cover
        if ($adalahCover && $model) {
            $model->images()->first()?->update(['is_cover' => true]);
        }
    }

    public function deleteAll(Model $model): void
    {
        foreach ($model->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }
}
