<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Room;
use App\Services\ImageService;
use App\Support\Access;

class ImageController extends Controller
{
    public function __construct(private ImageService $images)
    {
    }

    public function cover(Image $image)
    {
        abort_unless($this->allowed($image), 403);

        $this->images->setCover($image);

        return back()->with('success', 'Foto sampul diperbarui.');
    }

    public function destroy(Image $image)
    {
        abort_unless($this->allowed($image), 403);

        $this->images->delete($image);

        return back()->with('success', 'Foto dihapus.');
    }

    private function allowed(Image $image): bool
    {
        $owner = $image->imageable;

        return match (true) {
            $owner instanceof Property => Access::property($owner),
            $owner instanceof Room => Access::room($owner),
            $owner instanceof MaintenanceRequest => Access::maintenance($owner),
            default => false,
        };
    }
}
