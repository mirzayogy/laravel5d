<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $pelanggan->name ?? '') }}" placeholder="contoh: Budi Santoso" />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
            value="{{ old('email', $pelanggan->email ?? '') }}" placeholder="contoh: budi@example.com" />
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        Password @isset($pelanggan) <span class="text-secondary">(kosongkan jika tidak diubah)</span> @endisset
    </label>
    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
        autocomplete="new-password" />
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
            value="{{ old('phone', $pelanggan->profile->phone ?? '') }}" placeholder="contoh: 081234567890" />
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="city" class="form-label">Kota</label>
        <select id="city" name="city" class="form-select @error('city') is-invalid @enderror">
            <option value="">-- Pilih kota --</option>
            @foreach (\App\Models\UserProfile::KOTA as $kota)
                <option value="{{ $kota }}" @selected(old('city', $pelanggan->profile->city ?? '') === $kota)>{{ $kota }}</option>
            @endforeach
        </select>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat</label>
    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2"
        placeholder="Alamat lengkap (opsional)">{{ old('address', $pelanggan->profile->address ?? '') }}</textarea>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
