@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Pesanan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            @include('layouts.components.alert')
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <h3 class="card-title">Buat Pesanan</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-arrow-left-circle me-1" aria-hidden="true"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('pesanan.store') }}" method="POST">
                        @csrf

                        @if (auth()->user()->isAdmin())
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Pelanggan</label>
                            <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                                <option value="">-- Pilih pelanggan --</option>
                                @foreach ($semua_pelanggan as $pelanggan)
                                    <option value="{{ $pelanggan->id }}" @selected(old('user_id') == $pelanggan->id)>
                                        {{ $pelanggan->name }} ({{ $pelanggan->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @else
                            <p class="mb-3">Pesanan atas nama <strong>{{ auth()->user()->name }}</strong></p>
                        @endif

                        <label class="form-label d-block">Produk</label>
                        @error('produk')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror
                        @foreach ($errors->get('produk.*') as $daftar)
                            @foreach ($daftar as $pesan)
                                <div class="alert alert-danger py-2">{{ $pesan }}</div>
                            @endforeach
                        @endforeach
                        @foreach ($errors->get('jumlah.*') as $daftar)
                            @foreach ($daftar as $pesan)
                                <div class="alert alert-danger py-2">{{ $pesan }}</div>
                            @endforeach
                        @endforeach

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th style="width: 40px"></th>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Stok</th>
                                    <th style="width: 120px">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produk_per_kategori as $kategori => $daftar_produk)
                                    <tr class="table-light">
                                        <th colspan="5">{{ $kategori }}</th>
                                    </tr>
                                    @foreach ($daftar_produk as $produk)
                                        <tr class="align-middle" data-produk data-harga="{{ $produk->price }}">
                                            <td>
                                                <input type="checkbox" class="form-check-input cek" name="produk[]"
                                                    value="{{ $produk->id }}" id="produk-{{ $produk->id }}"
                                                    @checked(in_array($produk->id, array_map('intval', old('produk', [])), true)) />
                                            </td>
                                            <td><label for="produk-{{ $produk->id }}">{{ $produk->name }}</label></td>
                                            <td class="text-end">Rp {{ number_format($produk->price, 0, ',', '.') }}</td>
                                            <td class="text-end">{{ $produk->stock }}</td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm qty"
                                                    name="jumlah[{{ $produk->id }}]" min="1" max="{{ $produk->stock }}"
                                                    value="{{ old('jumlah.' . $produk->id, 1) }}" />
                                            </td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary">Tidak ada produk aktif yang tersedia.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <p class="fs-5">Estimasi total: <strong id="estimasi">Rp 0</strong></p>

                        <div class="d-flex flex-wrap justify-content-md-end gap-2">
                            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var baris = document.querySelectorAll('[data-produk]');

            function hitung() {
                var total = 0;
                baris.forEach(function (r) {
                    var cek = r.querySelector('.cek');
                    var qty = r.querySelector('.qty');
                    qty.disabled = !cek.checked;
                    if (cek.checked) {
                        total += Number(r.dataset.harga) * Math.max(1, Number(qty.value || 1));
                    }
                });
                document.getElementById('estimasi').textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            baris.forEach(function (r) {
                r.querySelector('.cek').addEventListener('change', hitung);
                r.querySelector('.qty').addEventListener('input', hitung);
            });
            hitung();
        })();
    </script>
@endsection
