@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')
    <div class="card"><div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pelanggan dan Alamat</label>
                <select name="address_id" class="form-select">
                    <option value="">-- Pilih --</option>
                    @foreach ($addresses as $a)
                        <option value="{{ $a->id }}" @selected(old('address_id') == $a->id)>{{ $a->user->name }} - {{ $a->address }}, {{ $a->city }}</option>
                    @endforeach
                </select>
            </div>

            @for ($i = 0; $i < 3; $i++)
                <div class="row g-2 mb-2">
                    <div class="col-8">
                        <select name="items[{{ $i }}][product_id]" class="form-select">
                            <option value="">-- Produk {{ $i + 1 }} --</option>
                            @foreach ($products as $p)
                                <option value="{{ $p->id }}" @selected(old("items.$i.product_id") == $p->id)>{{ $p->name }} (stok {{ $p->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <input type="number" min="1" name="items[{{ $i }}][quantity]" value="{{ old("items.$i.quantity") }}" class="form-control" placeholder="Jumlah">
                    </div>
                </div>
            @endfor

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection
