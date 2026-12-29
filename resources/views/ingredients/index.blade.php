@extends('layouts.app')

@section('title', 'Ingredients - Recipe App Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Ingredients</h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-soft-pink">
                <div class="card-table-title">Add New Ingredient</div>
                <form action="{{ route('ingredients.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ingredient Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Butter, Flour, Sugar" required>
                    </div>
                    <button type="submit" class="btn btn-soft-pink w-100">
                        <i class="fa-solid fa-plus me-1"></i> Add Ingredient
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-table">
                <div class="card-table-title">Ingredient List</div>
                <div class="table-responsive">
                    <table class="table custom-table mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ingredient Name</th>
                                <th>Used In Recipes</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ingredients as $index => $ingredient)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $ingredient->name }}</td>
                                <td>
                                    <span class="badge-soft-pink">{{ $ingredient->recipes_count }} Recipes</span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('ingredients.destroy', $ingredient->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this ingredient?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-action-delete py-1 px-2">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No ingredients yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
