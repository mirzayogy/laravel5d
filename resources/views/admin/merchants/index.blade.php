@extends('layouts.app')
@section('title', 'Merchants')
@section('page-title', 'Merchant Management Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Merchants</li>
@endsection

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="bi bi-shop me-1"></i> Merchants ({{ $merchants->count() }})
        </h3>
        <div class="card-tools ms-auto">
            @can('create', \App\Models\Merchant::class)
            <a href="{{ route('admin.merchants.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Add Merchant
            </a>
            @endcan
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Banner</th>
                        <th>Store Name</th>
                        <th>Owner</th>
                        <th>Phone</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Menus</th>
                        <th width="160">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($merchants as $i => $merchant)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if($merchant->banner_image)
                                <img src="{{ asset('storage/' . $merchant->banner_image) }}" alt="{{ $merchant->store_name }}" class="banner-thumb border">
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </td>
                        <td><strong>{{ $merchant->store_name }}</strong></td>
                        <td>{{ $merchant->owner->name ?? '-' }}</td>
                        <td>{{ $merchant->phone_number }}</td>
                        <td><i class="fas fa-star text-warning"></i> {{ number_format($merchant->rating, 2) }}</td>
                        <td>
                            <span class="badge text-bg-{{ $merchant->is_open ? 'success' : 'secondary' }}">
                                {{ $merchant->is_open ? 'Open' : 'Closed' }}
                            </span>
                        </td>
                        <td><span class="badge text-bg-info">{{ $merchant->menus_count }}</span></td>
                        <td>
                            @can('update', $merchant)
                            <a href="{{ route('admin.merchants.edit', $merchant) }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @endcan
                            @can('delete', $merchant)
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-action="{{ route('admin.merchants.destroy', $merchant) }}"
                                    data-name="{{ $merchant->store_name }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No merchants found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
