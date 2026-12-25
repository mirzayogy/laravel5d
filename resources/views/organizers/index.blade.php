@extends('layouts.app')

@section('title', 'Penyelenggara')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Penyelenggara'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Penyelenggara</h2>
                <a href="{{ route('organizers.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                </a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>Kota</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Lomba</th>
                            <th style="width: 40px">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($organizers as $organizer)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $organizer->name }}</td>
                                <td>{{ $organizer->city }}</td>
                                <td>{{ $organizer->phone ?? '-' }}</td>
                                <td>{{ $organizer->email ?? '-' }}</td>
                                <td>{{ $organizer->contests_count }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('organizers.edit', $organizer) }}" class="btn btn-outline-secondary"
                                            aria-label="Ubah {{ $organizer->name }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#modal-hapus-{{ $organizer->id }}"
                                            aria-label="Hapus {{ $organizer->name }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    @include('layouts.components.modal-hapus', [
                                        'id' => $organizer->id,
                                        'name' => $organizer->name,
                                        'url' => route('organizers.destroy', $organizer),
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary">Belum ada data penyelenggara.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
