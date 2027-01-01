@extends('layouts.app')
@section('title', 'Menus')
@section('page-title', 'Menu Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Menus</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="card-title mb-0">
            <i class="bi bi-card-list me-1"></i> Menus ({{ $menus->count() }})
        </h3>
        <div class="card-tools ms-auto d-flex gap-2">
            @if(Route::has('admin.reports.menus.pdf'))
                <a href="{{ route('admin.reports.menus.pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
            @endif
            <a href="{{ route('admin.menus.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Add Menu
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Photo</th>
                        <th>Menu Name</th>
                        <th>Merchant</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Prep Time</th>
                        <th>Tags</th>
                        <th>Status</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $i => $menu)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="menu-thumb border">
                            @else
                                <span class="text-muted small">No photo</span>
                            @endif
                        </td>
                        <td><strong>{{ $menu->name }}</strong></td>
                        <td>{{ $menu->merchant->store_name ?? '-' }}</td>
                        <td>{{ $menu->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>{{ $menu->preparation_time_minutes }} min</td>
                        <td>
                            @foreach($menu->tags as $tag)
                            <span class="badge" style="background: {{ $tag->color }}">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $menu->is_available ? 'success' : 'secondary' }}">
                                {{ $menu->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </td>
                        <td>
                            @can('update', $menu)
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @endcan
                            @can('delete', $menu)
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.menus.destroy', $menu) }}"
                                    data-name="{{ $menu->name }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-4">No menus found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
