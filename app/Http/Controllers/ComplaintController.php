<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::with(['user', 'category'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('title', 'like', "%{$keyword}%")
                        ->orWhere('ticket_code', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('complaints.index', [
            'complaints' => $complaints,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Complaint $complaint)
    {
        $complaint->load([
            'user',
            'category',
            'handler',
            'attachments',
            'responses.user',
            'statusHistories.changer',
        ]);

        return view('complaints.show', compact('complaint'));
    }
}