<div class="mb-3">
    <label for="name" class="form-label">Nama Penyelenggara <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
        value="{{ old('name', $organizer->name ?? '') }}" placeholder="contoh: Perkumpulan Kicau Mania Banjarbaru" />
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="city" class="form-label">Kota <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city"
        value="{{ old('city', $organizer->city ?? '') }}" placeholder="contoh: Banjarbaru" />
    @error('city')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Telepon</label>
    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
        value="{{ old('phone', $organizer->phone ?? '') }}" placeholder="contoh: 0812 3456 7890" />
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
        value="{{ old('email', $organizer->email ?? '') }}" placeholder="contoh: panitia@example.com" />
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
