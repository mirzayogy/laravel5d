@php
    $selectedPewangis = old('pewangi_ids', isset($layanan) ? $layanan->pewangis->pluck('id')->all() : []);
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="kode_layanan" class="form-label">Kode Layanan <span class="text-danger">*</span></label>
        <input type="text" id="kode_layanan" name="kode_layanan"
            value="{{ old('kode_layanan', $layanan->kode_layanan ?? '') }}"
            class="form-control @error('kode_layanan') is-invalid @enderror" placeholder="LYN-009" required maxlength="20">
        @error('kode_layanan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-8">
        <label for="nama_layanan" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
        <input type="text" id="nama_layanan" name="nama_layanan"
            value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}"
            class="form-control @error('nama_layanan') is-invalid @enderror" required maxlength="100">
        @error('nama_layanan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="kategori_layanan_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="kategori_layanan_id" name="kategori_layanan_id"
            class="form-select @error('kategori_layanan_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected((string) old('kategori_layanan_id', $layanan->kategori_layanan_id ?? '') === (string) $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        @error('kategori_layanan_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-3">
        <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
        <select id="satuan" name="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
            @foreach (['kg' => 'Kilogram (kg)', 'pcs' => 'Satuan (pcs)', 'pasang' => 'Pasang'] as $val => $lbl)
                <option value="{{ $val }}" @selected(old('satuan', $layanan->satuan ?? 'kg') === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
        @error('satuan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-3">
        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" step="100" min="0" id="harga" name="harga"
            value="{{ old('harga', isset($layanan) ? (int) $layanan->harga : '') }}"
            class="form-control @error('harga') is-invalid @enderror" required>
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-2">
        <label for="estimasi_hari" class="form-label">Estimasi (hari) <span class="text-danger">*</span></label>
        <input type="number" min="1" max="30" id="estimasi_hari" name="estimasi_hari"
            value="{{ old('estimasi_hari', $layanan->estimasi_hari ?? 2) }}"
            class="form-control @error('estimasi_hari') is-invalid @enderror" required>
        @error('estimasi_hari')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label d-block">Pilihan Pewangi Tersedia</label>
        <div class="d-flex flex-wrap gap-3">
            @foreach ($pewangis as $pewangi)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="pewangi_ids[]" value="{{ $pewangi->id }}"
                        id="pewangi-{{ $pewangi->id }}" @checked(in_array($pewangi->id, $selectedPewangis))>
                    <label class="form-check-label" for="pewangi-{{ $pewangi->id }}">
                        {{ $pewangi->nama }} ({{ \App\Support\LaundryFormat::rupiah($pewangi->biaya_tambahan) }})
                    </label>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_aktif" name="is_aktif" value="1"
                @checked(old('is_aktif', $layanan->is_aktif ?? true))>
            <label class="form-check-label" for="is_aktif">Layanan aktif dan dapat dipilih</label>
        </div>
    </div>
</div>
