<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($semua_kategori as $kategori)
            <option value="{{ $kategori->id }}" @selected(old('category_id', $produk->category_id ?? '') == $kategori->id)>
                {{ $kategori->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="sku" class="form-label">SKU</label>
        <input type="text" class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku"
            value="{{ old('sku', $produk->sku ?? '') }}" placeholder="contoh: ELK-004" />
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label for="name" class="form-label">Nama Produk</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $produk->name ?? '') }}" placeholder="contoh: Keyboard Mekanik" />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Harga (Rp)</label>
        <input type="number" min="0" class="form-control @error('price') is-invalid @enderror" id="price" name="price"
            value="{{ old('price', $produk->price ?? '') }}" placeholder="contoh: 150000" />
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="stock" class="form-label">Stok</label>
        <input type="number" min="0" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock"
            value="{{ old('stock', $produk->stock ?? 0) }}" />
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label d-block">Status</label>
    @foreach (\App\Models\Product::STATUS as $nilai => $label)
        <div class="form-check form-check-inline">
            <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status"
                id="status-{{ $nilai }}" value="{{ $nilai }}" @checked(old('status', $produk->status ?? 'aktif') === $nilai) />
            <label class="form-check-label" for="status-{{ $nilai }}">{{ $label }}</label>
        </div>
    @endforeach
    @error('status')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
