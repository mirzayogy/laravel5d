@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <form method="GET" class="d-flex gap-2">
                    <input type="search" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama...">
                    <button class="btn btn-secondary">Cari</button>
                </form>
                <a href="{{ route('customers.create') }}" class="btn btn-success">Tambah Pelanggan</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Jumlah Alamat</th><th>Opsi</th></tr></thead>
                    <tbody>
                    @forelse ($items as $item)
                    <tr>
                        <td>{{ $items->firstItem() + $loop->index }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->addresses_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('customers.addresses.index', $item) }}" class="btn btn-sm btn-info">Alamat</a>
                            <a href="{{ route('customers.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('customers.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
