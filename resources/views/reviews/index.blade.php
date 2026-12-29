@extends('layouts.app')

@section('title', 'Reviews - Recipe App Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Recipe Reviews</h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-soft-pink">
                <div class="card-table-title">Add Review</div>
                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Recipe</label>
                        <select name="recipe_id" class="form-select" required>
                            <option value="">Select Recipe...</option>
                            @foreach($recipes as $recipe)
                                <option value="{{ $recipe->id }}">{{ $recipe->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rating (1-5)</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Fair</option>
                            <option value="1">1 - Poor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Comment</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Write your review..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-soft-pink w-100">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submit Review
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-table">
                <div class="card-table-title">All Reviews</div>
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th>Recipe</th>
                                <th>Reviewer</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                            <tr>
                                <td class="fw-bold">{{ $review->recipe->title ?? '-' }}</td>
                                <td>{{ $review->user->name ?? '-' }}</td>
                                <td>
                                    <span class="badge-soft-pink">
                                        <i class="fa-solid fa-star text-warning me-1"></i>{{ $review->rating }}/5
                                    </span>
                                </td>
                                <td class="small">{{ $review->comment ?? '-' }}</td>
                                <td class="text-end">
                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-action-delete py-1 px-2">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No reviews yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
