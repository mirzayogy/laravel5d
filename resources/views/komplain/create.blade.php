@extends('layouts.app')

@section('title', 'Ajukan Klaim Garansi')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ajukan Klaim Garansi</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('komplain.index') }}">Klaim Garansi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ajukan</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('komplain.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="transaksi_id" class="form-label">Nota Cucian (Selesai / Diambil) <span class="text-danger">*</span></label>
                        <select id="transaksi_id" name="transaksi_id" class="form-select @error('transaksi_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Nota --</option>
                            @foreach ($transaksis as $trx)
                                <option value="{{ $trx->id }}" @selected((string) old('transaksi_id', $selectedTransaksiId) === (string) $trx->id)>
                                    {{ $trx->kode_nota }} - {{ $trx->pelanggan->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('transaksi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="kategori" class="form-label">Kategori Keluhan <span class="text-danger">*</span></label>
                        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="noda" @selected(old('kategori') === 'noda')>Noda Belum Hilang</option>
                            <option value="tertukar" @selected(old('kategori') === 'tertukar')>Pakaian Tertukar</option>
                            <option value="rusak" @selected(old('kategori') === 'rusak')>Pakaian Rusak</option>
                            <option value="terlambat" @selected(old('kategori') === 'terlambat')>Selesai Terlambat</option>
                            <option value="lainnya" @selected(old('kategori') === 'lainnya')>Lainnya</option>
                        </select>
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Penjelasan Keluhan <span class="text-danger">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror"
                            placeholder="Jelaskan kondisi cucian yang dikeluhkan..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('komplain.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">Kirim Klaim</button>
            </div>
        </form>
    </div>
@endsection
