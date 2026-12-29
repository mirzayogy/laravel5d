@extends('layouts.app')

@section('title', 'Categories - Recipe App Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Recipe Categories</h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-soft-pink">
                <div class="card-table-title">Add New Category</div>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Desserts & Pastry" required>
                    </div>
                    <button type="submit" class="btn btn-soft-pink w-100">
                        <i class="fa-solid fa-plus me-1"></i> Add Category
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-table">
                <div class="card-table-title">Category List</div>
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Total Recipes</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $category->name }}</td>
                                <td class="text-muted small">{{ $category->slug }}</td>
                                <td>
                                    <a href="{{ route('dashboard', ['category' => $category->id]) }}" class="badge-soft-pink text-decoration-none">
                                        {{ $category->recipes_count }} Recipes
                                    </a>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-action-delete py-1 px-2">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No categories yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
