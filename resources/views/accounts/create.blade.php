@extends('layouts.app')

@section('title', 'Tambah Akun')
@section('back', route('accounts.index'))

@section('content')
<form action="{{ route('accounts.store') }}" method="POST" class="panel form-card">
    @csrf
    @include('accounts._form', [
        'account'      => null,
        'submitLabel'  => 'Simpan Akun',
        'balanceLabel' => 'Saldo Awal',
        'balanceHint'  => 'Saldo akun sebelum transaksi dicatat.',
    ])
</form>
@endsection
