<?php

namespace App\Services;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class KamarService
{
    /**
     * Simpan kamar beserta fasilitasnya. Kos mengikuti tipe kamar yang dipilih.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpan(Kamar $kamar, array $data): void
    {
        DB::transaction(function () use ($kamar, $data) {
            $kamar->fill(Arr::except($data, 'fasilitas'));
            $kamar->kos_id = TipeKamar::findOrFail($data['tipe_kamar_id'])->kos_id;
            $kamar->save();
            $kamar->fasilitas()->sync($data['fasilitas'] ?? []);
        });
    }
}
