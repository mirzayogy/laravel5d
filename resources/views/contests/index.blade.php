@extends('layouts.app')

@section('title', 'Lomba')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Lomba'])
@endsection

@section('content')
    <div class="col-12">
        @include('layouts.components.alert')

        <div class="card mb-4">
            <div class="card-header d-flex align-items-center">
                <h2 class="card-title me-auto">Daftar Lomba</h2>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('contests.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i> Tambah Data
                    </a>
                @endif
            </div>
            <div class="card-body">
                <form action="{{ route('contests.index') }}" method="GET" class="row g-2 mb-3" role="search">
                    <div class="col-12 col-md-5">
                        <input type="search" name="q" value="{{ request()->string('q') }}" class="form-control"
                            placeholder="Cari nama lomba atau kota" aria-label="Cari nama lomba atau kota" />
                    </div>
                    <div class="col-12 col-md-3">
                        <select name="status" class="form-select" aria-label="Saring status">
                            <option value="">Semua status</option>
                            @foreach (\App\Models\Contest::STATUSES as $key => $text)
                                <option value="{{ $key }}" @selected((string) request()->string('status') === (string) $key)>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari
                        </button>
                        <a href="{{ route('contests.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama</th>
                                <th>Penyelenggara</th>
                                <th>Tempat</th>
                                <th>Tanggal</th>
                                <th>Biaya</th>
                                <th>Status</th>
                                <th>Peserta</th>
                                <th style="width: 40px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contests as $contest)
                                <tr class="align-middle">
                                    <td>{{ $contests->firstItem() + $loop->index }}</td>
                                    <td><a href="{{ route('contests.show', $contest) }}">{{ $contest->name }}</a></td>
                                    <td>{{ $contest->organizer->name }}</td>
                                    <td>{{ $contest->venue }}, {{ $contest->city }}</td>
                                    <td class="text-nowrap">{{ $contest->held_on->format('d-m-Y') }}</td>
                                    <td class="text-nowrap">Rp {{ number_format($contest->registration_fee, 0, ',', '.') }}</td>
                                    <td>@include('contests.status')</td>
                                    <td>{{ $contest->birds_count }}</td>
                                    <td class="text-end">
                                        @include('layouts.components.row-actions', [
                                            'route' => 'contests',
                                            'model' => $contest,
                                            'readonly' => ! auth()->user()->isAdmin(),
                                        ])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-secondary">Data lomba tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $contests->links() }}
            </div>
        </div>
    </div>
@endsection
