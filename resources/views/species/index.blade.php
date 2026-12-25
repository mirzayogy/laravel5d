@extends('layouts.app')

@section('title', 'Spesies')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Spesies'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Spesies</h2>
                <a href="{{ route('species.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                </a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>Nama Ilmiah</th>
                            <th>Keterangan</th>
                            <th>Burung</th>
                            <th>Juri</th>
                            <th style="width: 40px">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allSpecies as $species)
                            <tr class="align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $species->name }}</td>
                                <td><em>{{ $species->scientific_name ?? '-' }}</em></td>
                                <td>{{ $species->description ?? '-' }}</td>
                                <td>{{ $species->birds_count }}</td>
                                <td>{{ $species->judges_count }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('species.edit', $species) }}" class="btn btn-outline-secondary"
                                            aria-label="Ubah {{ $species->name }}">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#modal-hapus-{{ $species->id }}"
                                            aria-label="Hapus {{ $species->name }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    @include('layouts.components.modal-hapus', [
                                        'id' => $species->id,
                                        'name' => $species->name,
                                        'url' => route('species.destroy', $species),
                                        'note' => $species->judges_count && ! $species->birds_count
                                            ? "Sertifikasi {$species->judges_count} juri untuk spesies ini ikut terhapus."
                                            : null,
                                    ])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary">Belum ada data spesies.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
