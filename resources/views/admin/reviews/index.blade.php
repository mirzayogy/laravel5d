@extends('layouts.app')
@section('title', 'Reviews')
@section('page-title', 'Review Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Reviews</li>
@endsection

@section('content')
<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-star-half me-1"></i> Customer Reviews ({{ $reviews->count() }})
        </h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Merchant</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Merchant Reply</th>
                        <th width="110">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $i => $review)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><code>{{ $review->order->order_code ?? '-' }}</code></td>
                        <td><strong>{{ $review->customer->name ?? '-' }}</strong></td>
                        <td>{{ $review->merchant->store_name ?? '-' }}</td>
                        <td>
                            <span class="text-warning">
                                @for($star = 1; $star <= 5; $star++)
                                    <i class="fas fa-star{{ $star <= $review->rating ? '' : '-o' }}"></i>
                                @endfor
                            </span>
                            <span class="fw-bold ms-1">({{ $review->rating }})</span>
                        </td>
                        <td>{{ Str::limit($review->comment, 60) }}</td>
                        <td>
                            @if($review->merchant_reply)
                                <span class="text-success"><i class="fas fa-reply me-1"></i>{{ Str::limit($review->merchant_reply, 50) }}</span>
                            @else
                                <span class="text-muted fst-italic">No reply yet</span>
                            @endif
                        </td>
                        <td>
                            @if(auth()->check() && auth()->user()->isAdmin())
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.reviews.destroy', $review) }}"
                                    data-name="review for {{ $review->order->order_code ?? 'order' }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No reviews found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
