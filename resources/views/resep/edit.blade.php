@extends('layouts.app')

@section('title', 'Edit Recipe - Recipe App')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Edit Recipe</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-light border" style="color: #6c757d;">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-soft-pink p-0 overflow-hidden">
                <div class="py-3 px-4 text-white fw-bold" style="background: linear-gradient(135deg, #f7a8c4, #f48fb1);">
                    <h5 class="m-0">Edit Recipe: {{ $recipe->title }}</h5>
                </div>
                <div class="p-4">
                    <form action="{{ route('resep.update', $recipe->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Recipe Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $recipe->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cook Time (Minutes)</label>
                                <input type="number" name="cook_time_minutes" class="form-control" value="{{ old('cook_time_minutes', $recipe->cook_time_minutes) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Difficulty</label>
                                <select name="difficulty" class="form-select">
                                    <option value="easy" {{ old('difficulty', $recipe->difficulty) == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ old('difficulty', $recipe->difficulty) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="hard" {{ old('difficulty', $recipe->difficulty) == 'hard' ? 'selected' : '' }}>Hard</option>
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
                                            <input class="form-check-input" type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" id="ing-{{ $ingredient->id }}"
                                                {{ in_array($ingredient->id, $selectedIngredients) ? 'checked' : '' }}>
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
                            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $recipe->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-light border" style="color: #6c757d;">Cancel</a>
                            <button type="submit" class="btn btn-soft-pink">Update Recipe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
