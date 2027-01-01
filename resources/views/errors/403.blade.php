@extends('layouts.app')
@section('title', '403 Forbidden')
@section('page-title', '403 Forbidden')

@section('breadcrumb')
    <li class="breadcrumb-item active">403 Forbidden</li>
@endsection

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 text-center">
        <div class="card card-outline card-danger shadow-sm">
            <div class="card-body py-5">
                <h1 class="display-1 fw-bold text-danger mb-2">403</h1>
                <h4 class="mb-3"><i class="bi bi-shield-lock text-danger me-2"></i> Access Denied</h4>
                <p class="text-muted mb-4">
                    {{ $exception->getMessage() ?: 'You do not have permission to access this resource.' }}
                </p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
