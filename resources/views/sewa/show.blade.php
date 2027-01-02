@extends('layouts.app')

@section('judul', 'Detail Sewa')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title me-auto">{{ $sewa->penghuni->user->name }} <x-status :nilai="$sewa->status" /></h3>
            @if ($sewa->status === 'aktif')
                <form action="{{ route('sewa.akhiri', $sewa) }}" method="POST" class="d-flex gap-2"
                    onsubmit="return confirm('Akhiri sewa ini? Kamar akan kembali kosong.')">
                    @csrf
                    @method('PATCH')
                    <button name="status" value="selesai" class="btn btn-sm btn-outline-secondary">Selesai</button>
                    <button name="status" value="diputus" class="btn btn-sm btn-outline-danger">Putus Kontrak</button>
                </form>
            @endif
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-2">Kamar</dt>
                <dd class="col-sm-4">{{ $sewa->kamar->kos->nama_kos }} - {{ $sewa->kamar->nomor_kamar }} ({{ $sewa->kamar->tipeKamar->nama_tipe }})</dd>
                <dt class="col-sm-2">Periode</dt>
                <dd class="col-sm-4">{{ ucfirst($sewa->periode) }}{{ $sewa->perpanjang_otomatis ? ', perpanjang otomatis' : '' }}</dd>
                <dt class="col-sm-2">Tanggal</dt>
                <dd class="col-sm-4">{{ $sewa->tanggal_mulai->format('d-m-Y') }} s.d. {{ $sewa->tanggal_selesai?->format('d-m-Y') ?? 'belum ditentukan' }}</dd>
                <dt class="col-sm-2">Harga / Deposit</dt>
                <dd class="col-sm-4">@rupiah($sewa->harga_sewa) / @rupiah($sewa->deposit)</dd>
            </dl>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h3 class="card-title">Tagihan</h3></div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle text-nowrap">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Periode</th>
                        <th>Jatuh Tempo</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sewa->tagihan->sortByDesc('id') as $tagihan)
                        <tr>
                            <td>{{ $tagihan->kode_tagihan }}</td>
                            <td>{{ ucfirst($tagihan->jenis) }}</td>
                            <td>{{ $tagihan->periode }}</td>
                            <td>{{ $tagihan->jatuh_tempo->format('d-m-Y') }}</td>
                            <td class="text-end">@rupiah($tagihan->jumlah)</td>
                            <td><x-status :nilai="$tagihan->status" /></td>
                            <td class="text-wrap"><x-daftar-pembayaran :tagihan="$tagihan" /></td>
                            <td>
                                @if ($tagihan->sisaBisaDibayar() > 0)
                                    <x-modal-bayar :tagihan="$tagihan" />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end">@rupiah($sewa->tagihan->sum('jumlah'))</th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <h2 class="fs-5">Tambah Tagihan</h2>
    <x-kartu-form :action="route('sewa.tagihan', $sewa)" :kembali="route('sewa.index')">
        <div class="row">
            <div class="col-md-3">
                <x-select name="jenis" label="Jenis" :pilihan="collect(App\Models\Tagihan::JENIS)->mapWithKeys(fn ($j) => [$j => ucfirst($j)])" />
            </div>
            <div class="col-md-3"><x-input name="periode" type="month" label="Periode" :value="now()->format('Y-m')" /></div>
            <div class="col-md-3"><x-input name="jumlah" type="number" label="Jumlah (Rp)" min="1" step="any" /></div>
            <div class="col-md-3"><x-input name="jatuh_tempo" type="date" label="Jatuh Tempo" /></div>
        </div>
    </x-kartu-form>
@endsection
