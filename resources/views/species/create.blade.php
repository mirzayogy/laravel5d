@extends('layouts.app')

@section('title', 'Tambah Spesies')

@section('breadcrumb')
    @include('layouts.components.content-header', [
        'title' => 'Tambah Spesies',
        'parent' => ['Spesies', route('species.index')],
    ])
@endsection

@section('content')
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('species.store') }}" method="POST">
                    @csrf
                    @include('species.form')

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('species.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
