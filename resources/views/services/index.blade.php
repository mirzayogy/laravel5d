@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">Layanan</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Layanan</li>
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="app-content">
  <div class="container-fluid">
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Layanan</h3>
        <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">+ Tambah Layanan</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:80px">Foto</th><th>Nama</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Durasi</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($services as $service)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>@if ($service->photo)<img src="{{ asset('storage/' . $service->photo) }}" alt="" class="thumb">@else<span class="thumb thumb-empty">{{ strtoupper(substr($service->name, 0, 1)) }}</span>@endif</td><td>{{ $service->name }}</td>
                <td>{{ $service->category->name ?? '-' }}</td>
                <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                <td>{{ $service->duration_minutes }} menit</td>
                <td>
                  <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-sm">Ubah</a>
                  <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection