@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Tambah Pelanggan</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('pelanggan._form')
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
@endsection
