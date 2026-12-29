@extends('layouts.app')

@section('title', 'Dashboard - Recipe App Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Recipe App Dashboard</h2>
        <a href="{{ route('resep.create') }}" class="btn btn-soft-pink">
            <i class="fa-solid fa-plus me-1"></i> Add Recipe
        </a>
    </div>

    <!-- 4 Cards Statistik Pastel (Clickable) -->
    <div class="row g-4">
        <div class="col-md-3">
            <a href="{{ route('categories.index') }}" class="stat-card card-pink">
                <div class="stat-label">Categories</div>
                <div class="stat-value">{{ $categoriesCount }}</div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('dashboard') }}" class="stat-card card-teal">
                <div class="stat-label">Recipes</div>
                <div class="stat-value">{{ $recipesCount }}</div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('ingredients.index') }}" class="stat-card card-blue">
                <div class="stat-label">Ingredients</div>
                <div class="stat-value">{{ $ingredientsCount }}</div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('reviews.index') }}" class="stat-card card-amber">
                <div class="stat-label">Reviews</div>
                <div class="stat-value">{{ $reviewsCount }}</div>
            </a>
        </div>
    </div>

    <!-- Recipes Table -->
    <div class="card-table mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="card-table-title mb-0">Recent Recipes</div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-sm {{ !$selectedCategory ? 'btn-soft-pink py-1 px-3' : 'btn-outline-secondary' }}">
                    All
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('dashboard', ['category' => $category->id]) }}"
                       class="btn btn-sm {{ (string)$selectedCategory === (string)$category->id ? 'btn-soft-pink py-1 px-3' : 'btn-action-edit' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="table-responsive">
            <table class="table custom-table mb-0">
                <thead>
                    <tr>
                        <th>Recipe Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Cook Time</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRecipes as $recipe)
                    <tr>
                        <td class="fw-bold">
                            <a href="{{ route('resep.show', $recipe->id) }}" class="text-decoration-none" style="color: #3e3238;">
                                {{ $recipe->title }}
                            </a>
                        </td>
                        <td>
                            <span class="badge-soft-pink">
                                {{ $recipe->category->name ?? 'Category ' . $recipe->category_id }}
                            </span>
                        </td>
                        <td>{{ $recipe->user->name ?? 'Unknown' }}</td>
                        <td>{{ $recipe->cook_time_minutes }} Minutes</td>
                        <td>
                            <span class="badge-difficulty">
                                {{ ucfirst($recipe->difficulty ?? 'easy') }}
                            </span>
                        </td>
                        <td>
                            @if($recipe->is_published)
                                <span class="badge-published">Published</span>
                            @else
                                <span class="badge-draft">Draft</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('resep.show', $recipe->id) }}" class="btn btn-sm btn-light border py-1 px-2 me-1" style="color: #55444b;">
                                <i class="fa-regular fa-eye me-1"></i>View
                            </a>
                            @if(auth()->check() && auth()->id() === $recipe->user_id)
                                <a href="{{ route('resep.edit', $recipe->id) }}" class="btn btn-sm btn-action-edit py-1 px-2 me-1">Edit</a>
                                <form action="{{ route('resep.destroy', $recipe->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this recipe?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-action-delete py-1 px-2">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No recipes found. Click "Add Recipe" to create one!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
