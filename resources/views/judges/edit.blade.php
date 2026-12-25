@extends('layouts.app')

@section('title', 'Ubah Juri')

@section('breadcrumb')
    @include('layouts.components.content-header', [
        'title' => 'Ubah Juri',
        'parent' => ['Juri', route('judges.index')],
    ])
@endsection

@section('content')
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('judges.update', $judge) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('judges.form')

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('judges.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
