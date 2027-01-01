@extends('layouts.app')
@section('title', isset($tag) ? 'Edit Tag' : 'Add Tag')
@section('page-title', isset($tag) ? 'Edit Tag' : 'Add New Tag')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tags.index') }}">Tags</a></li>
    <li class="breadcrumb-item active">{{ isset($tag) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">{{ isset($tag) ? 'Edit Tag' : 'Tag Form' }}</h3>
    </div>
    <form action="{{ isset($tag) ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" method="POST">
        @csrf
        @if(isset($tag)) @method('PUT') @endif

        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tag->name ?? '') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Slug</label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $tag->slug ?? '') }}" required>
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Color</label>
                <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', $tag->color ?? '#10B981') }}">
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i> {{ isset($tag) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>
@endsection
