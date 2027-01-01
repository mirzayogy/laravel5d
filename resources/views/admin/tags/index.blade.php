@extends('layouts.app')
@section('title', 'Tags')
@section('page-title', 'Tag Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tags</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="bi bi-tags me-1"></i> Tags ({{ $tags->count() }})
        </h3>
        <div class="card-tools ms-auto">
            <a href="{{ route('admin.tags.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Add Tag
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Tag Name</th>
                        <th>Slug</th>
                        <th>Color</th>
                        <th>Menus</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $i => $tag)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge" style="background: {{ $tag->color }}">{{ $tag->name }}</span></td>
                        <td><code>{{ $tag->slug }}</code></td>
                        <td>
                            <span style="display:inline-block;width:18px;height:18px;border-radius:4px;vertical-align:middle;background:{{ $tag->color }}" class="me-1"></span>
                            {{ $tag->color }}
                        </td>
                        <td><span class="badge text-bg-secondary">{{ $tag->menus_count }}</span></td>
                        <td>
                            <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.tags.destroy', $tag) }}"
                                    data-name="{{ $tag->name }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No tags found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
