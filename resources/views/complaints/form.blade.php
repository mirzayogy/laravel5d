@php
    $c = $complaint ?? null;
@endphp

@if ($c)
    <div class="mb-3">
        <label class="form-label">Kode Tiket</label>
        <input type="text" class="form-control" value="{{ $c->ticket_code }}" disabled>
    </div>
    <div class="mb-3">
        <label class="form-label">Pelapor</label>
        <input type="text" class="form-control" value="{{ $c->user?->name ?? '-' }}" disabled>
    </div>
@else
    <div class="mb-3">
        <label for="user_id" class="form-label">Pelapor</label>
        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">-- Pilih pelapor --</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Sementara dipilih manual. Setelah login dibuat, otomatis memakai user yang sedang masuk.</div>
    </div>
@endif

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $c?->category_id) === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul Pengaduan</label>
    <input type="text" id="title" name="title" value="{{ old('title', $c?->title) }}" maxlength="200"
        class="form-control @error('title') is-invalid @enderror">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="5"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $c?->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="location" class="form-label">Lokasi</label>
        <input type="text" id="location" name="location" value="{{ old('location', $c?->location) }}"
            maxlength="255" class="form-control @error('location') is-invalid @enderror">
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="incident_date" class="form-label">Tanggal Kejadian</label>
        <input type="date" id="incident_date" name="incident_date"
            value="{{ old('incident_date', $c?->incident_date?->format('Y-m-d')) }}"
            class="form-control @error('incident_date') is-invalid @enderror">
        @error('incident_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_anonymous" value="0">
    <input type="checkbox" class="form-check-input" id="is_anonymous" name="is_anonymous" value="1"
        @checked(old('is_anonymous', $c?->is_anonymous ?? false))>
    <label class="form-check-label" for="is_anonymous">Kirim sebagai anonim (nama pelapor disembunyikan)</label>
</div>

<div class="mb-3">
    <label for="attachments" class="form-label">Foto Bukti (opsional)</label>
    <input type="file" id="attachments" name="attachments[]" multiple
        accept="image/jpeg,image/png,image/webp"
        class="form-control @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror">
    @error('attachments')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @error('attachments.*')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Maksimal 3 foto, format JPG/PNG/WEBP, masing-masing maksimal 2 MB.</div>
</div>