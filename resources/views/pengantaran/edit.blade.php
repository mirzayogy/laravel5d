@extends('layouts.app')

@section('title', 'Ubah Jadwal Antar-Jemput')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">Ubah Jadwal {{ $pengantaran->transaksi->kode_nota }}</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('pengantaran.index') }}">Antar-Jemput</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="card shadow-sm">
        <form action="{{ route('pengantaran.update', $pengantaran) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            @foreach (['jemput' => 'Jemput', 'antar' => 'Antar', 'jemput_antar' => 'Jemput & Antar'] as $v => $l)
                                <option value="{{ $v }}" @selected($pengantaran->jenis === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach (['dijadwalkan' => 'Dijadwalkan', 'dalam_perjalanan' => 'Dalam Perjalanan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $v => $l)
                                <option value="{{ $v }}" @selected($pengantaran->status === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kurir</label>
                        <select name="kurir_id" class="form-select">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach ($kurirs as $kurir)
                                <option value="{{ $kurir->id }}" @selected($pengantaran->kurir_id === $kurir->id)>{{ $kurir->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jadwal</label>
                        <input type="datetime-local" name="jadwal_antar" value="{{ $pengantaran->jadwal_antar->format('Y-m-d\TH:i') }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Biaya (Rp)</label>
                        <input type="number" step="1000" min="0" name="biaya" value="{{ (int) $pengantaran->biaya }}" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Alamat Tujuan</label>
                        <input type="text" name="alamat_tujuan" value="{{ $pengantaran->alamat_tujuan }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" rows="2" class="form-control">{{ $pengantaran->catatan }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pengantaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
            </div>
        </form>
    </div>
@endsection
