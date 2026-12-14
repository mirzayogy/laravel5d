@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Fasilitas')

@section('actions')
    @if (Route::has('facilities.edit') && \App\Support\Access::admin())
        <a href="{{ route('facilities.edit', $facility) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Ubah</a>
    @endif
    <a href="{{ route('facilities.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
@php $isRoom = $facility->scope === 'room'; $users = $isRoom ? $facility->rooms : $facility->properties; @endphp
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <div class="mb-3"><i class="fas {{ $isRoom ? 'fa-door-open' : 'fa-building' }} fa-3x text-primary"></i></div>
                <h3 class="profile-username">{{ $facility->name }}</h3>
                <p class="text-muted">{{ Label::badge('facility_scope', $facility->scope) }}</p>
                <ul class="list-group list-group-unbordered mb-3 text-left">
                    <li class="list-group-item">
                        <b>{{ $isRoom ? 'Dipasang di kamar' : 'Disediakan di kos' }}</b>
                        <span class="float-right">{{ $users->count() }}</span>
                    </li>
                </ul>
                <p class="text-muted small mb-0">
                    {{ $isRoom ? 'Fasilitas kamar dipasang di kamar tertentu, misalnya AC atau Wi-Fi.' : 'Fasilitas kos dipakai bersama oleh seluruh penghuni kos, misalnya parkir atau laundry.' }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $isRoom ? 'Kamar yang memakai fasilitas ini' : 'Kos yang menyediakan fasilitas ini' }}</h3>
            </div>
            <div class="card-body table-responsive p-0">
                @if ($isRoom)
                    <table class="table table-striped mb-0">
                        <thead><tr><th>Kos</th><th>No. Kamar</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($facility->rooms as $room)
                                <tr>
                                    <td>{{ $room->property->name }}</td>
                                    <td>{{ $room->room_number }}</td>
                                    <td>{{ Label::badge('room_status', $room->status) }}</td>
                                    <td class="text-right"><a href="{{ route('rooms.show', $room) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum dipakai di kamar mana pun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="table table-striped mb-0">
                        <thead><tr><th>Kos</th><th>Jenis</th><th>Kota</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($facility->properties as $property)
                                <tr>
                                    <td>{{ $property->name }}</td>
                                    <td>{{ Label::badge('kost_type', $property->gender_type) }}</td>
                                    <td>{{ $property->city }}</td>
                                    <td class="text-right"><a href="{{ route('properties.show', $property) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum dipakai di kos mana pun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
