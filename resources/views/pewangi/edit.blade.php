@extends('layouts.app')

@section('title', 'Ubah Pewangi')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ubah Pewangi</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pewangi.index') }}">Pewangi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('pewangi.update', $pewangi) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('pewangi._form')
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pewangi.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
            </div>
        </form>
    </div>
@endsection
