@extends('layouts.app')

@section('content')
<div class="col-12"><div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a class="btn btn-outline-primary btn-sm" href="?bulan={{ $bulan->copy()->subMonth()->format('Y-m') }}">Sebelumnya</a>
        <h5 class="mb-0">{{ $bulan->locale('id')->translatedFormat('F Y') }}</h5>
        <a class="btn btn-outline-primary btn-sm" href="?bulan={{ $bulan->copy()->addMonth()->format('Y-m') }}">Berikutnya</a>
    </div>
    <div class="table-responsive"><div class="kalender">
        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h) <strong>{{ $h }}</strong> @endforeach
        @for ($i = 1; $i < $bulan->dayOfWeekIso; $i++) <span></span> @endfor
        @for ($d = 1; $d <= $bulan->daysInMonth; $d++)
            @php($tgl = $bulan->copy()->day($d))
            <div class="hari {{ $tgl->isToday() ? 'ini' : '' }}">
                {{ $d }}
                @foreach ($acara[$tgl->toDateString()] ?? [] as [$jenis, $teks])
                    <div class="acara {{ $jenis }}">{{ $teks }}</div>
                @endforeach
            </div>
        @endfor
    </div></div>
</div></div></div>
<style>
.kalender { display: grid; grid-template-columns: repeat(7, minmax(90px, 1fr)); gap: 6px; }
.hari { min-height: 90px; border: 1px solid #B4D4FF; border-radius: 10px; padding: 6px; }
.hari.ini { border: 2px solid #176B87; background: #EEF5FF; }
.acara { font-size: .75rem; border-radius: 6px; padding: 2px 5px; margin-top: 4px; background: #B4D4FF; }
.acara.praktikum { background: #176B87; color: #fff; }
</style>
@endsection
