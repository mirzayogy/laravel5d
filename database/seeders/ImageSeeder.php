<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Foto contoh (ilustrasi SVG) untuk kos dan kamar, disimpan di disk "public".
 * Aman dijalankan berulang: model yang sudah punya foto dilewati.
 *
 *   php artisan db:seed --class=ImageSeeder
 */
class ImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Property::all() as $property) {
            $palette = $property->gender_type === 'female'
                ? ['wall' => '#fbe4ee', 'roof' => '#c2185b', 'accent' => '#f48fb1']
                : ['wall' => '#e3eefb', 'roof' => '#1565c0', 'accent' => '#64b5f6'];

            $this->attach($property, [
                $this->facade($property->name, $palette),
                $this->commonRoom($property->name, $palette),
            ], 'property');

            foreach ($property->rooms as $room) {
                $this->attach($room, [$this->bedroom($property->name, $room->room_number, $palette)], 'room');
            }
        }
    }

    /** @param  array<int, string>  $svgs */
    private function attach(Model $model, array $svgs, string $folder): void
    {
        if ($model->images()->exists()) {
            return;
        }

        foreach ($svgs as $i => $svg) {
            $path = "images/{$folder}/contoh-{$model->getKey()}-".($i + 1).'.svg';
            Storage::disk('public')->put($path, $svg);

            $model->images()->create([
                'path' => $path,
                'is_cover' => $i === 0,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function frame(string $inner, string $caption, string $bg = '#f4f6f9'): string
    {
        $caption = htmlspecialchars($caption, ENT_XML1);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">'
            .'<rect width="800" height="500" fill="'.$bg.'"/>'.$inner
            .'<rect x="0" y="440" width="800" height="60" fill="#000" opacity=".55"/>'
            .'<text x="24" y="478" font-family="Arial, sans-serif" font-size="24" fill="#fff">'.$caption.'</text>'
            .'<text x="776" y="478" font-family="Arial, sans-serif" font-size="14" text-anchor="end" fill="#ddd">Ilustrasi contoh</text>'
            .'</svg>';
    }

    private function facade(string $name, array $c): string
    {
        $windows = '';
        foreach ([0, 1] as $row) {
            foreach ([0, 1, 2, 3] as $col) {
                if ($row === 1 && in_array($col, [1, 2], true)) {
                    continue; // area pintu masuk
                }

                $windows .= '<rect x="'.(190 + $col * 110).'" y="'.(150 + $row * 110).'" width="70" height="70" rx="4" fill="#fff9c4" stroke="#78909c" stroke-width="3"/>'
                    .'<line x1="'.(225 + $col * 110).'" y1="'.(150 + $row * 110).'" x2="'.(225 + $col * 110).'" y2="'.(220 + $row * 110).'" stroke="#78909c" stroke-width="2"/>';
            }
        }

        $inner = '<rect y="380" width="800" height="60" fill="#a5d6a7"/>'
            .'<polygon points="150,120 400,50 650,120" fill="'.$c['roof'].'"/>'
            .'<rect x="150" y="120" width="500" height="260" fill="'.$c['wall'].'" stroke="#78909c" stroke-width="3"/>'
            .$windows
            .'<rect x="365" y="290" width="70" height="90" rx="4" fill="'.$c['accent'].'" stroke="#455a64" stroke-width="3"/>'
            .'<circle cx="423" cy="338" r="4" fill="#455a64"/>'
            .'<circle cx="700" cy="330" r="38" fill="#66bb6a"/><rect x="694" y="350" width="12" height="40" fill="#795548"/>';

        return $this->frame($inner, $name.' - Tampak depan', '#e1f5fe');
    }

    private function commonRoom(string $name, array $c): string
    {
        $inner = '<rect y="330" width="800" height="110" fill="#d7ccc8"/>'
            .'<rect x="60" y="60" width="220" height="150" rx="6" fill="#bbdefb" stroke="#78909c" stroke-width="4"/>'
            .'<line x1="170" y1="60" x2="170" y2="210" stroke="#78909c" stroke-width="3"/>'
            .'<rect x="120" y="260" width="360" height="90" rx="14" fill="'.$c['accent'].'"/>'
            .'<rect x="120" y="225" width="360" height="50" rx="14" fill="'.$c['roof'].'" opacity=".85"/>'
            .'<rect x="540" y="280" width="190" height="14" fill="#8d6e63"/>'
            .'<rect x="555" y="294" width="12" height="60" fill="#8d6e63"/><rect x="703" y="294" width="12" height="60" fill="#8d6e63"/>'
            .'<rect x="590" y="240" width="90" height="40" rx="4" fill="#37474f"/>'
            .'<rect x="560" y="120" width="170" height="90" rx="4" fill="#fff" stroke="#90a4ae" stroke-width="3"/>'
            .'<text x="645" y="175" font-family="Arial, sans-serif" font-size="20" text-anchor="middle" fill="#455a64">Wi-Fi</text>';

        return $this->frame($inner, $name.' - Ruang bersama', '#fafafa');
    }

    private function bedroom(string $property, string $number, array $c): string
    {
        $inner = '<rect y="320" width="800" height="120" fill="#d7ccc8"/>'
            .'<rect x="520" y="70" width="210" height="150" rx="6" fill="#bbdefb" stroke="#78909c" stroke-width="4"/>'
            .'<line x1="625" y1="70" x2="625" y2="220" stroke="#78909c" stroke-width="3"/>'
            .'<rect x="70" y="90" width="150" height="240" rx="4" fill="#a1887f" stroke="#6d4c41" stroke-width="3"/>'
            .'<line x1="145" y1="90" x2="145" y2="330" stroke="#6d4c41" stroke-width="3"/>'
            .'<circle cx="135" cy="215" r="4" fill="#3e2723"/><circle cx="155" cy="215" r="4" fill="#3e2723"/>'
            .'<rect x="270" y="230" width="230" height="110" rx="10" fill="'.$c['accent'].'" stroke="#546e7a" stroke-width="3"/>'
            .'<rect x="270" y="200" width="70" height="50" rx="10" fill="#fff"/>'
            .'<rect x="270" y="270" width="230" height="70" rx="8" fill="'.$c['roof'].'" opacity=".8"/>'
            .'<rect x="560" y="290" width="150" height="12" fill="#8d6e63"/>'
            .'<rect x="570" y="302" width="10" height="42" fill="#8d6e63"/><rect x="690" y="302" width="10" height="42" fill="#8d6e63"/>';

        return $this->frame($inner, $property.' - Kamar '.$number, '#fffde7');
    }
}
