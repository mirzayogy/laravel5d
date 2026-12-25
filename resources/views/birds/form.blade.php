<div class="row">
    @if (auth()->user()->isAdmin())
        <div class="col-md-6">
            <x-select name="user_id" label="Pemilik" :options="$ownerOptions" :value="$bird->user_id ?? ''" required />
        </div>
    @endif
    <div class="col-md-6">
        <x-select name="species_id" label="Spesies" :options="$speciesOptions" :value="$bird->species_id ?? ''" required />
    </div>
    <div class="col-md-6">
        <x-input name="name" label="Nama Burung" :value="$bird->name ?? ''" placeholder="contoh: Petir" required />
    </div>
    <div class="col-md-6">
        <x-input name="ring_number" label="Nomor Ring" :value="$bird->ring_number ?? ''" placeholder="contoh: GTG-0001-AB" required />
    </div>
    <div class="col-md-6">
        <x-input type="date" name="hatched_on" label="Tanggal Menetas" :value="isset($bird) ? $bird->hatched_on?->format('Y-m-d') : ''" />
    </div>
    <div class="col-md-6">
        <x-input name="color" label="Warna" :value="$bird->color ?? ''" placeholder="contoh: Hitam" />
    </div>
</div>

<x-radio name="sex" label="Jenis Kelamin" :options="\App\Models\Bird::SEXES" :value="$bird->sex ?? ''" />
<x-radio name="is_active" label="Status" :options="[1 => 'Aktif', 0 => 'Tidak aktif']" :value="(int) ($bird->is_active ?? true)" />
