@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">Beautician</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Beautician</li>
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
      <div class="card-header">
        <h3 class="card-title mb-0">Daftar Beautician</h3>
        <a href="{{ route('beauticians.create') }}" class="btn btn-primary btn-sm">+ Tambah Beautician</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th style="width:80px">Foto</th><th>Nama</th>
              <th>Spesialisasi</th>
              <th>Status</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($beauticians as $beautician)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>@if ($beautician->photo)<img src="{{ asset('storage/' . $beautician->photo) }}" alt="" class="thumb">@else<span class="thumb thumb-empty">{{ strtoupper(substr($beautician->name, 0, 1)) }}</span>@endif</td><td>{{ $beautician->name }}</td>
                <td>{{ $beautician->specialty ?: '-' }}</td>
                <td>
                  @if ($beautician->status === 'active')
                    <span class="badge-pastel badge-active">Aktif</span>
                  @else
                    <span class="badge-pastel badge-inactive">Nonaktif</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('beauticians.edit', $beautician) }}" class="btn btn-warning btn-sm">Ubah</a>
                  <form action="{{ route('beauticians.destroy', $beautician) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted py-4">Belum ada beautician.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection