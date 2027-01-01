@extends('layouts.app')
@section('title', isset($menu) ? 'Edit Menu' : 'Add Menu')
@section('page-title', isset($menu) ? 'Edit Menu' : 'Add New Menu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.menus.index') }}">Menus</a></li>
    <li class="breadcrumb-item active">{{ isset($menu) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">{{ isset($menu) ? 'Edit Menu' : 'Menu Form' }}</h3>
    </div>
    <form action="{{ isset($menu) ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($menu)) @method('PUT') @endif

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Merchant</label>
                    <select name="merchant_id" class="form-select @error('merchant_id') is-invalid @enderror" required>
                        <option value="">-- Select Merchant --</option>
                        @foreach($merchants as $merchant)
                        <option value="{{ $merchant->id }}" {{ old('merchant_id', $menu->merchant_id ?? '') == $merchant->id ? 'selected' : '' }}>{{ $merchant->store_name }}</option>
                        @endforeach
                    </select>
                    @error('merchant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Menu Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $menu->name ?? '') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $menu->slug ?? '') }}" required>
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $menu->description ?? '') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Price (Rp)</label>
                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" min="0" value="{{ old('price', $menu->price ?? '') }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Preparation Time (min)</label>
                    <input type="number" name="preparation_time_minutes" class="form-control" min="1" value="{{ old('preparation_time_minutes', $menu->preparation_time_minutes ?? '') }}">
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_available" class="form-check-input" id="is_available" value="1" {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_available">Available</label>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tags</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($tags as $tag)
                    <div class="form-check">
                        <input type="checkbox" name="tags[]" class="form-check-input" id="tag_{{ $tag->id }}" value="{{ $tag->id }}"
                            {{ in_array($tag->id, old('tags', isset($menu) ? $menu->tags->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tag_{{ $tag->id }}">
                            <span class="badge" style="background: {{ $tag->color }}">{{ $tag->name }}</span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Menu Photo (optional, JPG/PNG/WEBP max 2MB)</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if(isset($menu) && $menu->image)
                    <div class="mt-2 d-flex align-items-center gap-3">
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-thumbnail" style="max-height: 90px;">
                        <div class="form-check">
                            <input type="checkbox" name="remove_image" class="form-check-input" id="remove_image" value="1">
                            <label class="form-check-label text-danger" for="remove_image">Remove current photo</label>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i> {{ isset($menu) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>
@endsection
