@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ([
            ['Kos', $jumlahKos, 'bi-houses', 'primary'],
            ['Penghuni', $jumlahPenghuni, 'bi-people', 'info'],
            ['Kamar Kosong', $statusKamar['kosong'] ?? 0, 'bi-door-open', 'success'],
            ['Kamar Terisi', $statusKamar['terisi'] ?? 0, 'bi-door-closed', 'warning'],
        ] as [$label, $nilai, $ikon, $warna])
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon text-bg-{{ $warna }} shadow-sm"><i class="bi {{ $ikon }}"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $label }}</span>
                        <span class="info-box-number">{{ $nilai }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
