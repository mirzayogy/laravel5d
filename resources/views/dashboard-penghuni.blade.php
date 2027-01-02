@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="fs-5">Selamat datang, {{ auth()->user()->name }}</h2>
            @if ($tagihanBelumLunas->isEmpty())
                <p class="mb-0">Semua tagihan Anda sudah lunas.</p>
            @else
                <p>
                    Anda memiliki {{ $tagihanBelumLunas->count() }} tagihan yang belum lunas.
                    Jatuh tempo terdekat {{ $tagihanBelumLunas->first()->jatuh_tempo->format('d-m-Y') }}.
                </p>
                <a href="{{ route('tagihan-saya') }}" class="btn btn-primary"><i class="bi bi-receipt me-1"></i> Lihat Tagihan</a>
            @endif
        </div>
    </div>
@endsection
