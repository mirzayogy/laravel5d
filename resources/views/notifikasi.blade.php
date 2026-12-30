@extends('layouts.app')

@section('content')
<div class="col-md-8 mt-3"><div class="card"><div class="card-body">
    <h5>Notifikasi</h5>
    @forelse ($notifikasi as $n)
        <div class="border-bottom py-2 {{ $n->read_at ? '' : 'fw-bold' }}">
            {{ $n->data['pesan'] }}<br>
            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div></div></div>
@endsection
