@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Buat Pengaduan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('complaints.index') }}">Pengaduan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Form Pengaduan Baru</h3>
            </div>
                <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    @include('complaints.form')
                </div>
                <div class="card-footer d-flex gap-2">
                    <button type="submit" class="btn btn-success">Kirim Pengaduan</button>
                    <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection