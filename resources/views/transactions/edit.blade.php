@extends('layouts.app')

@section('title', 'Ubah Transaksi')
@section('back', route('transactions.index'))

@section('content')
<form action="{{ route('transactions.update', $transaction) }}" method="POST" class="panel form-card">
    @csrf
    @method('PUT')
    @include('transactions._form', ['submitLabel' => 'Perbarui Transaksi'])
    <p class="hint">Saldo akun akan disesuaikan otomatis setelah disimpan.</p>
</form>

<div class="danger-zone">
    <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
          onsubmit="return confirm('Hapus transaksi ini? Saldo akun akan disesuaikan kembali.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-block"><x-icon name="trash" size="18" /> Hapus Transaksi</button>
    </form>
</div>
@endsection
