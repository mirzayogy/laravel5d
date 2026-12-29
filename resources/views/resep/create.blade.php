@extends('layouts.app')

@section('title', 'Add Recipe - Recipe App')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Add New Recipe</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-light border" style="color: #6c757d;">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-soft-pink p-0 overflow-hidden">
                <div class="py-3 px-4 text-white fw-bold" style="background: linear-gradient(135deg, #f7a8c4, #f48fb1);">
                    <h5 class="m-0">Add New Recipe Data</h5>
                </div>
                <div class="p-4">
                    <form action="{{ route('resep.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Recipe Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Strawberry Shortcake" required>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold mb-0">Category</label>
                                <a href="{{ route('categories.index') }}" class="small text-decoration-none" style="color: #d85d82;">+ Manage Categories</a>
                            </div>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cook Time (Minutes)</label>
                                <input type="number" name="cook_time_minutes" class="form-control" value="{{ old('cook_time_minutes') }}" placeholder="25" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Difficulty</label>
                                <select name="difficulty" class="form-select">
                                    <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ old('difficulty') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ old('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
                                </select>
                            </div>
                        </div>

                        @if($ingredients->count() > 0)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ingredients (Optional)</label>
                            <div class="row g-2 p-3 rounded border" style="background-color: #fff9fb; border-color: #fce4ec !important;">
                                @foreach($ingredients as $ingredient)
                                    <div class="col-md-4 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" id="ing-{{ $ingredient->id }}">
                                            <label class="form-check-label small" for="ing-{{ $ingredient->id }}">
                                                {{ $ingredient->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description & Instructions</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter ingredients summary or cooking steps..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-light border" style="color: #6c757d;">Cancel</a>
                            <button type="submit" class="btn btn-soft-pink">Save Recipe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
