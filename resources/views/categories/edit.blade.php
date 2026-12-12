@extends('layouts.app')

@section('title', 'Ubah Kategori')
@section('back', route('categories.index'))

@section('content')
<form action="{{ route('categories.update', $category) }}" method="POST" class="panel form-card">
    @csrf
    @method('PUT')
    @include('categories._form', ['submitLabel' => 'Perbarui Kategori'])
</form>

<div class="danger-zone">
    <form action="{{ route('categories.destroy', $category) }}" method="POST"
          onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-block"><x-icon name="trash" size="18" /> Hapus Kategori</button>
    </form>
</div>
@endsection
