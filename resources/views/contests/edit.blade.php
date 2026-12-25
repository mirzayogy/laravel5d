@extends('layouts.app')

@section('title', 'Ubah Lomba')

@section('breadcrumb')
    @include('layouts.components.content-header', [
        'title' => 'Ubah Lomba',
        'parent' => ['Lomba', route('contests.index')],
    ])
@endsection

@section('content')
    <div class="col-12 col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('contests.update', $contest) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('contests.form')

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('contests.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
