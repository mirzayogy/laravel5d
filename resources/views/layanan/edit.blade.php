@extends('layouts.app')

@section('title', 'Ubah Layanan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ubah Layanan</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('layanan.index') }}">Layanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('layanan.update', $layanan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('layanan._form')
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
            </div>
        </form>
    </div>
@endsection
