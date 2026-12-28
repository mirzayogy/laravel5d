@extends('layouts.app')

@section('header')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6"><h1 class="mb-0 fs-3">Pengguna</h1></div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Pengguna</li>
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
        <h3 class="card-title mb-0">Daftar Pengguna</h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
      </div>
      <div class="card-body p-0 table-responsive">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th style="width:60px">No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Role</th>
              <th>Booking</th>
              <th style="width:180px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $user)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}@if ($user->id === auth()->id()) <small class="text-muted">(kamu)</small>@endif</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?: '-' }}</td>
                <td>
                  <span class="badge-pastel badge-{{ $user->role }}">{{ $user->role === 'admin' ? 'Admin' : 'Customer' }}</span>
                </td>
                <td>{{ $user->bookings_count }}</td>
                <td>
                  <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Ubah</a>
                  @if ($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pengguna ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection