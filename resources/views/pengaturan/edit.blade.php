@extends('layouts.app')

@section('title', 'Profil & Pengaturan Outlet')

@section('breadcrumb')
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="me-auto">
            <h1 class="mb-0 fs-3">Profil Outlet</h1>
            <p class="small text-body-secondary mb-0">Identitas outlet yang tampil pada Nota PDF, halaman pelacakan, dan kalkulator harga.</p>
        </div>
        <a href="{{ route('estimasi.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Lihat Halaman Estimasi
        </a>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm" style="max-width: 820px;">
        <div class="card-header">
            <h2 class="card-title h6 mb-0 fw-semibold">Pengaturan Identitas & Nota</h2>
        </div>
        <form action="{{ route('pengaturan.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama_outlet" class="form-label">Nama Outlet</label>
                        <input type="text" id="nama_outlet" name="nama_outlet" value="{{ old('nama_outlet', $outlet->nama_outlet) }}" class="form-control @error('nama_outlet') is-invalid @enderror" required>
                        @error('nama_outlet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tagline" class="form-label">Tagline (opsional)</label>
                        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $outlet->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="kota" class="form-label">Kota / Wilayah</label>
                        <input type="text" id="kota" name="kota" value="{{ old('kota', $outlet->kota) }}" class="form-control @error('kota') is-invalid @enderror" required>
                        @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="telepon" class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $outlet->telepon) }}" class="form-control @error('telepon') is-invalid @enderror" required>
                        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $outlet->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-7">
                        <label for="jam_operasional" class="form-label">Jam Operasional</label>
                        <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $outlet->jam_operasional) }}" class="form-control @error('jam_operasional') is-invalid @enderror" required>
                        @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="biaya_antar_default" class="form-label">Biaya Antar Standar (Rp)</label>
                        <input type="number" min="0" step="500" id="biaya_antar_default" name="biaya_antar_default" value="{{ old('biaya_antar_default', (float) $outlet->biaya_antar_default) }}" class="form-control @error('biaya_antar_default') is-invalid @enderror" required>
                        @error('biaya_antar_default')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="catatan_nota" class="form-label">Catatan Kaki Nota PDF</label>
                        <input type="text" id="catatan_nota" name="catatan_nota" value="{{ old('catatan_nota', $outlet->catatan_nota) }}" class="form-control @error('catatan_nota') is-invalid @enderror" required>
                        @error('catatan_nota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Profil Outlet</button>
            </div>
        </form>
    </div>
@endsection
