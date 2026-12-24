@extends('layouts.app')

@section('title', 'Mutasi ' . $bahan->nama)

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">{{ $bahan->nama }}</h1></div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('bahan.index') }}">Stok Bahan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mutasi</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header"><h3 class="card-title mb-0">Ringkasan Stok</h3></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Kode</dt>
                        <dd class="col-7"><code>{{ $bahan->kode_bahan }}</code></dd>
                        <dt class="col-5">Stok Saat Ini</dt>
                        <dd class="col-7 fw-bold {{ $bahan->isStokMenipis() ? 'text-danger' : 'text-success' }}">
                            {{ number_format((float) $bahan->stok, 1, ',', '.') }} {{ $bahan->satuan }}
                        </dd>
                        <dt class="col-5">Minimum</dt>
                        <dd class="col-7">{{ number_format((float) $bahan->stok_minimum, 1, ',', '.') }} {{ $bahan->satuan }}</dd>
                        <dt class="col-5">Pemasok</dt>
                        <dd class="col-7 mb-0">{{ $bahan->pemasok ?? '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header"><h3 class="card-title mb-0">Catat Mutasi Stok</h3></div>
                <form action="{{ route('bahan.mutasi', $bahan) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="mb-2">
                            <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                            <select id="jenis" name="jenis" class="form-select form-select-sm" required>
                                <option value="masuk" @selected(old('jenis') === 'masuk')>Stok Masuk (Pembelian)</option>
                                <option value="keluar" @selected(old('jenis') === 'keluar')>Stok Keluar (Pemakaian)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="jumlah" class="form-label">Jumlah ({{ $bahan->satuan }}) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.1" id="jumlah" name="jumlah" value="{{ old('jumlah') }}"
                                class="form-control form-control-sm @error('jumlah') is-invalid @enderror" required>
                            @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label for="tgl_mutasi" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="tgl_mutasi" name="tgl_mutasi" value="{{ old('tgl_mutasi', today()->format('Y-m-d')) }}"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-0">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" class="form-control form-control-sm" maxlength="255">
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('bahan.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Mutasi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header"><h3 class="card-title mb-0">Riwayat Mutasi</h3></div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th class="text-end">Jumlah</th>
                                <th>Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bahan->mutasis as $mutasi)
                                <tr>
                                    <td>{{ \App\Support\LaundryFormat::tanggal($mutasi->tgl_mutasi) }}</td>
                                    <td>
                                        <span class="badge {{ $mutasi->jenis === 'masuk' ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $mutasi->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ number_format((float) $mutasi->jumlah, 1, ',', '.') }} {{ $bahan->satuan }}</td>
                                    <td>{{ $mutasi->user->name }}</td>
                                    <td>{{ $mutasi->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat mutasi stok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
