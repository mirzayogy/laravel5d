@extends('layouts.app')

@section('title', 'Juri')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Juri'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Juri</h2>
                <a href="{{ route('judges.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('judges.index') }}" method="GET" class="row g-2 mb-3" role="search">
                    <div class="col-12 col-md-5">
                        <input type="search" name="q" value="{{ request()->string('q') }}" class="form-control"
                            placeholder="Cari nama, lisensi, atau kota" aria-label="Cari nama, lisensi, atau kota" />
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        <a href="{{ route('judges.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama</th>
                                <th>Nomor Lisensi</th>
                                <th>Kota</th>
                                <th>Pengalaman</th>
                                <th>Sertifikasi Spesies</th>
                                <th>Juri Ketua</th>
                                <th style="width: 40px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($judges as $judge)
                                <tr class="align-middle">
                                    <td>{{ $judges->firstItem() + $loop->index }}</td>
                                    <td>{{ $judge->name }}</td>
                                    <td>{{ $judge->license_number }}</td>
                                    <td>{{ $judge->city ?? '-' }}</td>
                                    <td>{{ $judge->years_of_experience }} tahun</td>
                                    <td>{{ $judge->species->pluck('name')->join(', ') ?: '-' }}</td>
                                    <td>{{ $judge->chaired_contests_count }} lomba</td>
                                    <td class="text-end">
                                        @include('layouts.components.row-actions', [
                                            'route' => 'judges',
                                            'model' => $judge,
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary">Data juri tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $judges->links() }}
            </div>
        </div>
    </div>
@endsection
