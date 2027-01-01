@extends('layouts.app')
@section('title', isset($merchant) ? 'Edit Merchant' : 'Add Merchant')
@section('page-title', isset($merchant) ? 'Edit Merchant' : 'Add New Merchant')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.merchants.index') }}">Merchants</a></li>
    <li class="breadcrumb-item active">{{ isset($merchant) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">{{ isset($merchant) ? 'Edit Merchant' : 'Merchant Form' }}</h3>
    </div>
    <form action="{{ isset($merchant) ? route('admin.merchants.update', $merchant) : route('admin.merchants.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($merchant)) @method('PUT') @endif

        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-semibold">Owner</label>
                <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                    <option value="">-- Select Owner --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $merchant->user_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Store Name</label>
                    <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $merchant->store_name ?? '') }}" required>
                    @error('store_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $merchant->slug ?? '') }}" required>
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $merchant->description ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $merchant->address ?? '') }}" required>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $merchant->phone_number ?? '') }}" required>
                    @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Rating</label>
                    <input type="number" name="rating" class="form-control" step="0.01" min="0" max="5" value="{{ old('rating', $merchant->rating ?? '0') }}">
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_open" class="form-check-input" id="is_open" value="1" {{ old('is_open', $merchant->is_open ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_open">Store is Open</label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Banner Image (optional, JPG/PNG/WEBP max 2MB)</label>
                <input type="file" name="banner_image" accept="image/*" class="form-control @error('banner_image') is-invalid @enderror">
                @error('banner_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if(isset($merchant) && $merchant->banner_image)
                    <div class="mt-2 d-flex align-items-center gap-3">
                        <img src="{{ asset('storage/' . $merchant->banner_image) }}" alt="{{ $merchant->store_name }}" class="img-thumbnail" style="max-height: 90px;">
                        <div class="form-check">
                            <input type="checkbox" name="remove_banner" class="form-check-input" id="remove_banner" value="1">
                            <label class="form-check-label text-danger" for="remove_banner">Remove current banner</label>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.merchants.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i> {{ isset($merchant) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>
@endsection
