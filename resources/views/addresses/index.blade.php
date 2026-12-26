@extends('layouts.app')

@section('title', 'Alamat ' . $customer->name)

@section('content')
    <div class="card mb-3"><div class="card-body table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Penerima</th><th>Alamat</th><th>Kota</th><th>Kode Pos</th><th>Opsi</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->recipient_name }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->city }}</td>
                    <td>{{ $item->postal_code }}</td>
                    <td>
                        <form method="POST" action="{{ route('addresses.destroy', $item) }}" onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada alamat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>

    <div class="card"><div class="card-body">
        <h5>Tambah Alamat</h5>
        <form method="POST" action="{{ route('customers.addresses.store', $customer) }}">
            @csrf
        <div class="mb-3">
            <label for="recipient_name" class="form-label">Nama Penerima</label>
            <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" class="form-control @error('recipient_name') is-invalid @enderror">
            @error('recipient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <input type="text" id="address" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror">
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">Kota</label>
            <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control @error('city') is-invalid @enderror">
            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="postal_code" class="form-label">Kode Pos</label>
            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" class="form-control @error('postal_code') is-invalid @enderror">
            @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div></div>
@endsection
