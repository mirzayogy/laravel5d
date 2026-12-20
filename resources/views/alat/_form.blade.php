<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
        <option value="">Pilih kategori</option>
        @foreach ($semua_kategori as $kategori)
            <option value="{{ $kategori->id }}" @selected(old('category_id', $alat->category_id ?? '') == $kategori->id)>
                {{ $kategori->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Alat</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
        value="{{ old('name', $alat->name ?? '') }}" placeholder="contoh: Tenda Dome 2 Orang" />
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
        rows="3">{{ old('description', $alat->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="stock" class="form-label">Stok</label>
        <input type="number" min="0" class="form-control @error('stock') is-invalid @enderror" id="stock"
            name="stock" value="{{ old('stock', $alat->stock ?? 0) }}" />
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="price_per_day" class="form-label">Harga Sewa / Hari (Rp)</label>
        <input type="number" min="0" step="1000" class="form-control @error('price_per_day') is-invalid @enderror"
            id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $alat->price_per_day ?? '') }}" />
        @error('price_per_day')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="condition" class="form-label">Kondisi</label>
        <select class="form-select @error('condition') is-invalid @enderror" id="condition" name="condition">
            @foreach (['good' => 'Baik', 'minor_damage' => 'Rusak ringan', 'broken' => 'Rusak'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('condition', $alat->condition ?? 'good') == $nilai)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('condition')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
