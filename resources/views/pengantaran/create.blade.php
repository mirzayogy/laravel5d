@extends('layouts.app')

@section('title', 'Tambah Jadwal Antar-Jemput')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Tambah Jadwal Antar-Jemput</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pengantaran.index') }}">Antar-Jemput</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('pengantaran.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="transaksi_id" class="form-label">Nota Transaksi <span class="text-danger">*</span></label>
                        <select id="transaksi_id" name="transaksi_id" class="form-select @error('transaksi_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Nota --</option>
                            @foreach ($transaksis as $trx)
                                <option value="{{ $trx->id }}" @selected((string) old('transaksi_id', $selectedTransaksiId) === (string) $trx->id)>
                                    {{ $trx->kode_nota }} — {{ $trx->pelanggan->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('transaksi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="antar">Antar</option>
                            <option value="jemput">Jemput</option>
                            <option value="jemput_antar">Jemput & Antar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kurir_id" class="form-label">Kurir</label>
                        <select id="kurir_id" name="kurir_id" class="form-select">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach ($kurirs as $kurir)
                                <option value="{{ $kurir->id }}">{{ $kurir->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="jadwal_antar" class="form-label">Jadwal <span class="text-danger">*</span></label>
                        <input type="datetime-local" id="jadwal_antar" name="jadwal_antar"
                            value="{{ old('jadwal_antar', now()->addDay()->setTime(14, 0)->format('Y-m-d\TH:i')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label for="biaya" class="form-label">Biaya (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="1000" min="0" id="biaya" name="biaya" value="{{ old('biaya', 10000) }}" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label for="alamat_tujuan" class="form-label">Alamat Tujuan <span class="text-danger">*</span></label>
                        <input type="text" id="alamat_tujuan" name="alamat_tujuan" value="{{ old('alamat_tujuan') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pengantaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
@endsection
