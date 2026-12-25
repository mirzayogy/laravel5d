@extends('layouts.app')

@section('title', 'Burung')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Burung'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Burung</h2>
                <a href="{{ route('birds.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('birds.index') }}" method="GET" class="row g-2 mb-3" role="search">
                    <div class="col-12 col-md-5">
                        <input type="search" name="q" value="{{ request()->string('q') }}" class="form-control"
                            placeholder="Cari nama atau nomor ring" aria-label="Cari nama atau nomor ring" />
                    </div>
                    <div class="col-12 col-md-3">
                        <select name="species_id" class="form-select" aria-label="Saring spesies">
                            <option value="">Semua spesies</option>
                            @foreach ($speciesOptions as $key => $text)
                                <option value="{{ $key }}" @selected((string) request()->string('species_id') === (string) $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        <a href="{{ route('birds.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama</th>
                                <th>Nomor Ring</th>
                                <th>Spesies</th>
                                <th>Pemilik</th>
                                <th>Kelamin</th>
                                <th>Menetas</th>
                                <th>Status</th>
                                <th style="width: 40px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($birds as $bird)
                                <tr class="align-middle">
                                    <td>{{ $birds->firstItem() + $loop->index }}</td>
                                    <td>{{ $bird->name }}</td>
                                    <td class="text-nowrap">{{ $bird->ring_number }}</td>
                                    <td>{{ $bird->species->name }}</td>
                                    <td>{{ $bird->owner->name }}</td>
                                    <td>{{ \App\Models\Bird::SEXES[$bird->sex] }}</td>
                                    <td class="text-nowrap">{{ $bird->hatched_on?->format('d-m-Y') ?? '-' }}</td>
                                    <td><span class="badge text-bg-{{ $bird->is_active ? 'success' : 'secondary' }}">{{ $bird->is_active ? 'Aktif' : 'Tidak aktif' }}</span></td>
                                    <td class="text-end">
                                        @include('layouts.components.row-actions', [
                                            'route' => 'birds',
                                            'model' => $bird,
                                            'note' => ! $bird->contests_count && $bird->health_records_count + $bird->training_logs_count
                                                ? "{$bird->health_records_count} catatan kesehatan dan {$bird->training_logs_count} catatan latihan ikut terhapus."
                                                : null,
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-secondary">Data burung tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $birds->links() }}
            </div>
        </div>
    </div>
@endsection
