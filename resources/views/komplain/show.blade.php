@extends('layouts.app')

@section('title', 'Detail Klaim ' . $komplain->transaksi->kode_nota)

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Detail Klaim Garansi</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('komplain.index') }}">Klaim Garansi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Nota {{ $komplain->transaksi->kode_nota }}</h3>
                    <span class="badge {{ \App\Support\LaundryFormat::statusKomplainBadge($komplain->status) }}">
                        {{ \App\Support\LaundryFormat::statusKomplainLabel($komplain->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <dl class="row mb-3">
                        <dt class="col-sm-4">Pelanggan</dt>
                        <dd class="col-sm-8">{{ $komplain->transaksi->pelanggan->nama }}</dd>
                        <dt class="col-sm-4">Pelapor</dt>
                        <dd class="col-sm-8">{{ $komplain->pelapor->name }}</dd>
                        <dt class="col-sm-4">Kategori</dt>
                        <dd class="col-sm-8">{{ \App\Support\LaundryFormat::kategoriKomplainLabel($komplain->kategori) }}</dd>
                        <dt class="col-sm-4">Deskripsi</dt>
                        <dd class="col-sm-8">{{ $komplain->deskripsi }}</dd>
                        <dt class="col-sm-4">Solusi</dt>
                        <dd class="col-sm-8">{{ \App\Support\LaundryFormat::solusiKomplainLabel($komplain->solusi) }}</dd>
                        <dt class="col-sm-4">Tanggapan</dt>
                        <dd class="col-sm-8">{{ $komplain->tanggapan ?? 'Belum ada tanggapan.' }}</dd>
                        <dt class="col-sm-4">Ditangani Oleh</dt>
                        <dd class="col-sm-8 mb-0">{{ $komplain->penangan?->name ?? '-' }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('komplain.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                    <a href="{{ route('transaksi.show', $komplain->transaksi) }}" class="btn btn-sm btn-outline-primary">Lihat Nota</a>
                </div>
            </div>
        </div>

        @if (auth()->user()?->isStaff())
            <div class="col-12 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header"><h3 class="card-title mb-0">Penanganan Klaim</h3></div>
                    <form action="{{ route('komplain.tanggapi', $komplain) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select" required>
                                    @foreach (['terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $v => $l)
                                        <option value="{{ $v }}" @selected($komplain->status === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="solusi" class="form-label">Solusi</label>
                                <select id="solusi" name="solusi" class="form-select">
                                    <option value="">-- Pilih Solusi --</option>
                                    @foreach (['cuci_ulang' => 'Cuci Ulang Gratis', 'potongan_harga' => 'Potongan Harga', 'ganti_rugi' => 'Ganti Rugi', 'lainnya' => 'Lainnya'] as $v => $l)
                                        <option value="{{ $v }}" @selected($komplain->solusi === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-0">
                                <label for="tanggapan" class="form-label">Tanggapan <span class="text-danger">*</span></label>
                                <textarea id="tanggapan" name="tanggapan" rows="3" class="form-control" required>{{ old('tanggapan', $komplain->tanggapan) }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">Simpan Tanggapan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
