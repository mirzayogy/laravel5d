@extends('layouts.app')

@section('breadcrumb')
    <div class="row">
        <div class="col-sm-6">
            <h1 class="mb-0 fs-3">Detail Pesanan</h1>
        </div>
        <div class="col-sm-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}">Pesanan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $order->order_number }}</li>
                </ol>
            </nav>
        </div>
    </div>
@endsection

@section('content')
    @php
        $terbayar = $order->payments->where('status', 'verified')->sum('amount');
        $sisa = max(0, $order->total_amount - $terbayar);
    @endphp

    <div class="row">
        <div class="col-12">
            @include('layouts.components.alert')
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Pelanggan</h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Nama</dt>
                        <dd>{{ $order->user->name }}</dd>
                        <dt>Email</dt>
                        <dd>{{ $order->user->email }}</dd>
                        <dt>Telepon</dt>
                        <dd>{{ $order->user->profile?->phone ?? '-' }}</dd>
                        <dt>Alamat</dt>
                        <dd class="mb-0">
                            {{ $order->user->profile?->address ?? '-' }}
                            @if ($order->user->profile?->city)
                                , {{ $order->user->profile->city }}
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">Tindakan</h3>
                </div>
                <div class="card-body d-flex flex-wrap gap-2">
                    @if (auth()->user()->isAdmin() && $order->status === 'paid')
                        <form action="{{ route('pesanan.kirim', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-truck me-1" aria-hidden="true"></i> Tandai dikirim
                            </button>
                        </form>
                    @endif
                    @if (auth()->user()->isAdmin() && $order->status === 'shipped')
                        <form action="{{ route('pesanan.selesai', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i> Tandai selesai
                            </button>
                        </form>
                    @endif
                    @if (in_array($order->status, auth()->user()->isAdmin() ? ['pending', 'paid'] : ['pending'], true))
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#modal-batal">
                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Batalkan pesanan
                        </button>
                    @endif
                    @if (in_array($order->status, ['completed', 'cancelled'], true))
                        <span class="text-secondary">Pesanan sudah final, tidak ada tindakan lanjutan.</span>
                    @elseif (! auth()->user()->isAdmin() && $order->status !== 'pending')
                        <span class="text-secondary">Pesanan Anda sedang diproses oleh admin.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title me-auto">{{ $order->order_number }}</h3>
                    @include('pesanan.status', ['status' => $order->status])
                </div>
                <div class="card-body">
                    <p class="text-secondary">
                        Tanggal pesanan: {{ $order->ordered_at?->format('d M Y H:i') ?? '-' }}
                    </p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Produk</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->products as $produk)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $produk->name }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->pivot->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ $produk->pivot->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($produk->pivot->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title me-auto">Pembayaran</h3>
                    <span class="text-secondary">
                        Terverifikasi Rp {{ number_format($terbayar, 0, ',', '.') }} dari
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th class="text-end">Jumlah</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th style="width: 170px">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($order->payments as $pembayaran)
                                <tr class="align-middle">
                                    <td>{{ $pembayaran->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td>{{ \App\Models\Payment::METHOD[$pembayaran->method] ?? $pembayaran->method }}</td>
                                    <td class="text-end">Rp {{ number_format($pembayaran->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($pembayaran->proofUrl())
                                            <a href="{{ $pembayaran->proofUrl() }}" target="_blank" rel="noopener">Lihat bukti</a>
                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>@include('pesanan.status', ['status' => $pembayaran->status])</td>
                                    <td>
                                        @if (auth()->user()->isAdmin() && $pembayaran->status === 'pending')
                                            <form action="{{ route('pembayaran.verifikasi', $pembayaran) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
                                            </form>
                                            <form action="{{ route('pembayaran.tolak', $pembayaran) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                            </form>
                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary">Belum ada pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($order->status === 'pending')
                        <hr />
                        <h5>Catat Pembayaran</h5>
                        <form action="{{ route('pembayaran.store', $order) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label d-block">Metode</label>
                                @foreach (\App\Models\Payment::METHOD as $nilai => $label)
                                    @continue($nilai === 'tunai' && ! auth()->user()->isAdmin())
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('method') is-invalid @enderror" type="radio"
                                            name="method" id="method-{{ $nilai }}" value="{{ $nilai }}"
                                            @checked(old('method', 'transfer') === $nilai) />
                                        <label class="form-check-label" for="method-{{ $nilai }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                                @error('method')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="amount" class="form-label">Jumlah (Rp)</label>
                                    <input type="number" min="1" class="form-control @error('amount') is-invalid @enderror"
                                        id="amount" name="amount" value="{{ old('amount', $sisa) }}" />
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="proof" class="form-label">Bukti Transfer</label>
                                    <input type="file" accept="image/*" class="form-control @error('proof') is-invalid @enderror"
                                        id="proof" name="proof" />
                                    @error('proof')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Wajib untuk transfer. Tidak perlu untuk tunai.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="note" class="form-label">Catatan</label>
                                <input type="text" class="form-control @error('note') is-invalid @enderror" id="note"
                                    name="note" value="{{ old('note') }}" placeholder="opsional" />
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan pembayaran
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <a href="{{ route('pesanan.index') }}" class="btn btn-sm btn-outline-secondary mb-4">Kembali</a>
        </div>
    </div>

    <div class="modal fade" id="modal-batal" tabindex="-1" aria-labelledby="modal-batal-label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-start">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-batal-label">Batalkan pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Yakin ingin membatalkan pesanan <strong>{{ $order->order_number }}</strong>?
                        Stok setiap produk akan dikembalikan.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <form action="{{ route('pesanan.batal', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Ya, batalkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
