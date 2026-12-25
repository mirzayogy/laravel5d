@extends('layouts.app')

@section('title', 'Pengguna')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Pengguna'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Pengguna</h2>
                <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('users.index') }}" method="GET" class="row g-2 mb-3" role="search">
                    <div class="col-12 col-md-5">
                        <input type="search" name="q" value="{{ request()->string('q') }}" class="form-control"
                            placeholder="Cari nama atau email" aria-label="Cari nama atau email" />
                    </div>
                    <div class="col-12 col-md-3">
                        <select name="level" class="form-select" aria-label="Saring level">
                            <option value="">Semua level</option>
                            @foreach (\App\Models\User::LEVELS as $key => $text)
                                <option value="{{ $key }}" @selected((string) request()->string('level') === (string) $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Level</th>
                                <th>Burung</th>
                                <th style="width: 40px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="align-middle">
                                    <td>{{ $users->firstItem() + $loop->index }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ \App\Models\User::LEVELS[$user->level] }}</td>
                                    <td>{{ $user->birds_count }}</td>
                                    <td class="text-end">
                                        @include('layouts.components.row-actions', ['route' => 'users', 'model' => $user])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary">Data pengguna tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
