@extends('layouts.app')

@section('title', $recipe->title . ' - Recipe App')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-decoration-none small" style="color: #d85d82;">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
            </a>
            <h2 class="page-title mb-0 mt-1">{{ $recipe->title }}</h2>
        </div>

        @if(auth()->check() && auth()->id() === $recipe->user_id)
            <div class="d-flex gap-2">
                <a href="{{ route('resep.edit', $recipe->id) }}" class="btn btn-action-edit px-3 py-2">
                    <i class="fa-solid fa-pen me-1"></i> Edit Recipe
                </a>
                <form action="{{ route('resep.destroy', $recipe->id) }}" method="POST" onsubmit="return confirm('Delete this recipe?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-action-delete px-3 py-2">
                        <i class="fa-solid fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <!-- Main Recipe Info & Instructions -->
        <div class="col-lg-8">
            <div class="card-soft-pink mb-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-soft-pink">
                        <i class="fa-solid fa-layer-group me-1"></i> {{ $recipe->category->name ?? 'Uncategorized' }}
                    </span>
                    <span class="badge-difficulty">
                        <i class="fa-solid fa-signal me-1"></i> {{ ucfirst($recipe->difficulty ?? 'easy') }}
                    </span>
                    <span class="badge bg-light text-dark border">
                        <i class="fa-regular fa-clock me-1"></i> {{ $recipe->cook_time_minutes }} Minutes
                    </span>
                    <span class="badge bg-light text-dark border">
                        <i class="fa-regular fa-user me-1"></i> By {{ $recipe->user->name ?? 'Unknown' }}
                    </span>
                </div>

                <h5 class="fw-bold mb-3" style="color: #d85d82;">
                    <i class="fa-solid fa-book-open me-2"></i>Description & Cooking Instructions
                </h5>
                <div class="p-3 rounded" style="background-color: #fff9fb; border: 1px solid #fce4ec; line-height: 1.75; white-space: pre-line;">{{ $recipe->description }}</div>
            </div>

            <!-- Reviews for this Recipe -->
            <div class="card-soft-pink">
                <h5 class="fw-bold mb-3" style="color: #d85d82;">
                    <i class="fa-regular fa-star me-2"></i>Reviews ({{ $recipe->reviews->count() }})
                </h5>

                @forelse($recipe->reviews as $review)
                    <div class="border-bottom pb-3 mb-3" style="border-color: #fdf0f4 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">{{ $review->user->name ?? 'User' }}</span>
                            <span class="badge-soft-pink">
                                <i class="fa-solid fa-star text-warning me-1"></i>{{ $review->rating }}/5
                            </span>
                        </div>
                        <p class="mb-0 small text-muted">{{ $review->comment ?: 'No comment.' }}</p>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No reviews yet for this recipe.</p>
                @endforelse

                @auth
                    <hr class="my-3" style="border-color: #fce4ec;">
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Rating</label>
                                <select name="rating" class="form-select form-select-sm" required>
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Good</option>
                                    <option value="3">3 - Average</option>
                                    <option value="2">2 - Fair</option>
                                    <option value="1">1 - Poor</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-bold">Comment</label>
                                <input type="text" name="comment" class="form-control form-control-sm" placeholder="Share your thoughts...">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-soft-pink btn-sm w-100 py-1">Send</button>
                            </div>
                        </div>
                    </form>
                @endauth
            </div>
        </div>

        <!-- Ingredients Sidebar Card -->
        <div class="col-lg-4">
            <div class="card-soft-pink">
                <h5 class="fw-bold mb-3" style="color: #d85d82;">
                    <i class="fa-solid fa-seedling me-2"></i>Ingredients
                </h5>
                @if($recipe->ingredients->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($recipe->ingredients as $ingredient)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0" style="border-color: #fdf0f4;">
                                <span>{{ $ingredient->name }}</span>
                                <span class="badge-soft-pink">{{ $ingredient->pivot->quantity ?? 'secukupnya' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small mb-0">No ingredients linked to this recipe yet.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
