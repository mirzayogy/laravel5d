<?php

namespace App\Services;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Foto polimorfik untuk Property, Room, dan MaintenanceRequest.
 * File disimpan di disk "public" (jalankan: php artisan storage:link).
 */
class ImageService
{
    /** @param  array<int, UploadedFile>|UploadedFile|null  $files */
    public function attach(Model $model, array|UploadedFile|null $files): void
    {
        if (! $files) {
            return;
        }

        $files = is_array($files) ? $files : [$files];

        $order = (int) $model->images()->reorder()->max('sort_order');
        $hasCover = $model->images()->where('is_cover', true)->exists();
        $folder = 'images/'.Str::snake(class_basename($model));

        foreach ($files as $file) {
            $model->images()->create([
                'path' => $file->store($folder, 'public'),
                'is_cover' => ! $hasCover,
                'sort_order' => ++$order,
            ]);

            $hasCover = true;
        }
    }

    public function setCover(Image $image): void
    {
        Image::where('imageable_type', $image->imageable_type)
            ->where('imageable_id', $image->imageable_id)
            ->update(['is_cover' => false]);

        $image->update(['is_cover' => true]);
    }

    public function delete(Image $image): void
    {
        $wasCover = $image->is_cover;
        $type = $image->imageable_type;
        $id = $image->imageable_id;

        Storage::disk('public')->delete($image->path);
        $image->delete();

        // Jika foto sampul dihapus, foto pertama yang tersisa menjadi sampul
        if ($wasCover) {
            Image::where('imageable_type', $type)->where('imageable_id', $id)
                ->orderBy('sort_order')->first()?->update(['is_cover' => true]);
        }
    }

    public function deleteAll(Model $model): void
    {
        foreach ($model->images()->get() as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }
}
