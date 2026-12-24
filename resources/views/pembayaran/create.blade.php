@extends('layouts.app')

@section('title', 'Catat Pembayaran')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Catat Pembayaran</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pembayaran.index') }}">Pembayaran</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Catat</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="transaksi_id" class="form-label">Nota Transaksi <span class="text-danger">*</span></label>
                        <select id="transaksi_id" name="transaksi_id" class="form-select @error('transaksi_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Nota --</option>
                            @foreach ($transaksis as $trx)
                                <option value="{{ $trx->id }}" @selected((string) old('transaksi_id', $selectedTransaksiId) === (string) $trx->id)>
                                    {{ $trx->kode_nota }} — {{ $trx->pelanggan->nama }} (Sisa: {{ \App\Support\LaundryFormat::rupiah($trx->sisaTagihan()) }})
                                </option>
                            @endforeach
                        </select>
                        @error('transaksi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="tgl_bayar" class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date" id="tgl_bayar" name="tgl_bayar" value="{{ old('tgl_bayar', today()->format('Y-m-d')) }}"
                            class="form-control @error('tgl_bayar') is-invalid @enderror" required>
                    </div>
                    <div class="col-md-3">
                        <label for="metode" class="form-label">Metode <span class="text-danger">*</span></label>
                        <select id="metode" name="metode" class="form-select @error('metode') is-invalid @enderror" required>
                            <option value="tunai" @selected(old('metode') === 'tunai')>Tunai (Langsung Terverifikasi)</option>
                            <option value="transfer" @selected(old('metode') === 'transfer')>Transfer Bank</option>
                            <option value="qris" @selected(old('metode') === 'qris')>QRIS</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="jumlah_bayar" class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="100" min="100" id="jumlah_bayar" name="jumlah_bayar"
                            value="{{ old('jumlah_bayar') }}" class="form-control @error('jumlah_bayar') is-invalid @enderror" required>
                        @error('jumlah_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-8">
                        <label for="bukti_bayar" class="form-label">Bukti Pembayaran (JPG/PNG/PDF, maks. 2 MB)</label>
                        <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf"
                            class="form-control @error('bukti_bayar') is-invalid @enderror">
                        @error('bukti_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan Pembayaran</button>
            </div>
        </form>
    </div>
@endsection
