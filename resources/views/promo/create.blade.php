@extends('layouts.app')

@section('title', 'Tambah Promo')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Tambah Promo</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('promo.index') }}">Promo</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('promo.store') }}" method="POST">
            @csrf
            <div class="card-body">@include('promo._form')</div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('promo.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Promo</button>
            </div>
        </form>
    </div>
@endsection
