<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $reviews = Review::with(['customer', 'merchant', 'order'])
            ->when($user->isMerchant(), fn ($q) => $q->whereHas('merchant', fn ($m) => $m->where('user_id', $user->id)))
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Request $request, Review $review)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Only administrators can delete reviews.');
        }

        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully!');
    }
}
