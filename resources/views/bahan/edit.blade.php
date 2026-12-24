@extends('layouts.app')

@section('title', 'Ubah Bahan Baku')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ubah {{ $bahan->nama }}</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('bahan.index') }}">Stok Bahan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('bahan.update', $bahan) }}" method="POST">
            @csrf @method('PUT')
            <div class="card-body">@include('bahan._form')</div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('bahan.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui Bahan</button>
            </div>
        </form>
    </div>
@endsection
