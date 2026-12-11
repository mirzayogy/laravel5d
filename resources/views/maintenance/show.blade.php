@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Detail Laporan Kerusakan')

@section('actions')
    <a href="{{ route('maintenance-requests.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $item->title }} {{ Label::badge('request_status', $item->status) }}</h3>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Kos / Kamar</dt>
                    <dd class="col-sm-8">{{ $item->room->property->name }} / <a href="{{ route('rooms.show', $item->room) }}">{{ $item->room->room_number }}</a></dd>
                    <dt class="col-sm-4">Pelapor</dt>
                    <dd class="col-sm-8">{{ $item->tenant->name }}</dd>
                    <dt class="col-sm-4">Prioritas</dt>
                    <dd class="col-sm-8">{{ Label::badge('priority', $item->priority) }}</dd>
                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $item->description }}</dd>
                    <dt class="col-sm-4">Dilaporkan</dt>
                    <dd class="col-sm-8">{{ Label::date($item->created_at, 'd/m/Y H:i') }}</dd>
                    <dt class="col-sm-4">Selesai</dt>
                    <dd class="col-sm-8">{{ Label::date($item->resolved_at, 'd/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Foto Kerusakan</h3></div>
            <div class="card-body">@include('partials.gallery', ['model' => $item])</div>
        </div>
    </div>
    <div class="col-md-5">
        @includeIf('maintenance._actions')
    </div>
</div>
@endsection
