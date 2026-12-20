<div class="row">
    <div class="col-md-8 mb-3">
        <label for="name" class="form-label">Nama Paket</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $paket->name ?? '') }}" placeholder="contoh: Paket Hemat 2 Orang" />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="price_per_day" class="form-label">Harga Paket / Hari (Rp)</label>
        <input type="number" min="0" step="1000" class="form-control @error('price_per_day') is-invalid @enderror"
            id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $paket->price_per_day ?? '') }}" />
        @error('price_per_day')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<label class="form-label">Isi Paket <small class="text-secondary">(isi jumlah, 0 berarti tidak termasuk)</small></label>
<table class="table table-bordered mb-3">
    <thead>
        <tr>
            <th>Alat</th>
            <th style="width: 160px">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($semua_alat as $alat)
            @php
                $jumlah = old(
                    'items.' . $alat->id,
                    isset($paket) ? ($paket->equipment->firstWhere('id', $alat->id)?->pivot->quantity ?? 0) : 0,
                );
            @endphp
            <tr class="align-middle">
                <td>{{ $alat->name }}</td>
                <td>
                    <input type="number" min="0" class="form-control form-control-sm"
                        name="items[{{ $alat->id }}]" value="{{ $jumlah }}" />
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@error('items.*')
    <div class="text-danger mb-3">{{ $message }}</div>
@enderror
