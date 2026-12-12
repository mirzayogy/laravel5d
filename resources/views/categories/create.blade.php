@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('back', route('categories.index'))

@section('content')
<form action="{{ route('categories.store') }}" method="POST" class="panel form-card">
    @csrf
    @include('categories._form', ['submitLabel' => 'Simpan Kategori'])
</form>
@endsection
