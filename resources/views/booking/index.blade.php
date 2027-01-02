@extends('layouts.app')

@section('judul', 'Booking Kamar')

@section('content')
    @php($staf = auth()->user()->isStaf())
    <x-tabel cari="Cari pemesan, kamar, atau status" judul="Daftar Booking" :data="$semuaBooking" :tambah="auth()->user()->can('create', App\Models\Booking::class) ? route('booking.create') : null"
        :kolom="['Pemesan', 'Kamar', 'Rencana Masuk', 'DP', 'Status', 'Opsi']">
        @foreach ($semuaBooking as $booking)
            <tr>
                <td>{{ $semuaBooking->firstItem() + $loop->index }}</td>
                <td>
                    {{ $booking->calonPenghuni->name }}
                    @if ($staf)
                        <div class="small text-secondary">{{ $booking->calonPenghuni->no_hp }}</div>
                    @endif
                </td>
                <td>{{ $booking->kamar->kos->nama_kos }} - {{ $booking->kamar->nomor_kamar }} ({{ $booking->kamar->tipeKamar->nama_tipe }})</td>
                <td class="text-nowrap">
                    {{ $booking->tanggal_masuk_rencana->format('d-m-Y') }}
                    <div class="small text-secondary">diajukan {{ $booking->created_at->format('d-m-Y') }}</div>
                </td>
                <td class="text-end text-nowrap">@rupiah($booking->dp)</td>
                <td><x-status :nilai="$booking->status" /></td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        @if ($staf && $booking->status === 'pending')
                            <form action="{{ route('booking.verifikasi', $booking) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <button name="status" value="disetujui" class="btn btn-sm btn-success">Setujui</button>
                                <button name="status" value="ditolak" class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        @elseif ($booking->bisaDibatalkan())
                            @if ($staf)
                                <a href="{{ route('sewa.create', ['booking' => $booking->id]) }}" class="btn btn-sm btn-primary">Buat Sewa</a>
                            @endif
                            <form action="{{ route('booking.batal', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
