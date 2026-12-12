@extends('layouts.app')

@section('title', 'Tambah Transaksi')
@section('back', route('dashboard'))

@section('content')
<form action="{{ route('transactions.store') }}" method="POST" class="panel form-card">
    @csrf
    @include('transactions._form', ['transaction' => null, 'submitLabel' => 'Simpan Transaksi'])
</form>
@endsection
