@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Penyewaan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item" aria-current="page"><a href="{{ route('penyewaan.index') }}">Penyewaan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-4">
                            <h3 class="card-title">Tambah Penyewaan</h3>
                        </div>
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                <a href="{{ route('penyewaan.index') }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-arrow-left-circle me-1" aria-hidden="true"></i>
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('penyewaan.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="user_id" class="form-label">Penyewa</label>
                                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id"
                                    name="user_id">
                                    <option value="">Pilih penyewa</option>
                                    @foreach ($semua_penyewa as $penyewa)
                                        <option value="{{ $penyewa->id }}" @selected(old('user_id') == $penyewa->id)>
                                            {{ $penyewa->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" value="{{ old('start_date') }}" />
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date" value="{{ old('end_date') }}" />
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <label class="form-label">Alat yang Disewa <small class="text-secondary">(isi jumlah, 0 berarti tidak disewa)</small></label>
                        <table class="table table-bordered mb-3">
                            <thead>
                                <tr>
                                    <th>Alat</th>
                                    <th>Harga / Hari</th>
                                    <th>Stok</th>
                                    <th style="width: 160px">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($semua_alat as $alat)
                                    <tr class="align-middle">
                                        <td>{{ $alat->name }}</td>
                                        <td>Rp {{ number_format($alat->price_per_day, 0, ',', '.') }}</td>
                                        <td>{{ $alat->stock }}</td>
                                        <td>
                                            <input type="number" min="0" max="{{ $alat->stock }}"
                                                class="form-control form-control-sm" name="items[{{ $alat->id }}]"
                                                value="{{ old('items.' . $alat->id, 0) }}" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @error('items')
                            <div class="text-danger mb-3">{{ $message }}</div>
                        @enderror
                        @error('items.*')
                            <div class="text-danger mb-3">{{ $message }}</div>
                        @enderror

                        <p class="text-secondary">Total harga dihitung otomatis: harga x jumlah x lama sewa (hari).</p>

                        <div class="d-flex flex-wrap justify-content-md-end gap-2">
                            <a href="{{ route('penyewaan.index') }}" class="btn btn-secondary">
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
@endsection
