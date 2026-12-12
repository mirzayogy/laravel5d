@extends('layouts.app')

@section('title', 'Transfer Antar Akun')
@section('back', route('dashboard'))

@section('content')
<a href="{{ route('transfers.create') }}" class="btn btn-block" style="margin-bottom: 16px;">
    <x-icon name="repeat" size="18" /> Transfer Baru
</a>

<section class="panel" aria-label="Riwayat transfer">
    @if ($transfers->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="repeat" size="26" /></span>
            <strong>Belum ada transfer</strong>
            <span>Pindahkan saldo antar akun, misalnya dari Bank ke Dompet.</span>
        </div>
    @else
        <ul class="list">
            @foreach ($transfers as $transfer)
                <li>
                    <div class="list-item">
                        <span class="cat-icon transfer" aria-hidden="true"><x-icon name="repeat" size="20" /></span>
                        <span class="list-body">
                            <span class="list-title">{{ $transfer->fromAccount->name }} → {{ $transfer->toAccount->name }}</span>
                            <span class="list-sub">{{ $transfer->transfer_date->translatedFormat('d M Y') }}{{ $transfer->description ? ' · ' . $transfer->description : '' }}</span>
                        </span>
                        <span class="amount">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</span>
                        <form action="{{ route('transfers.destroy', $transfer) }}" method="POST" style="margin:0"
                              onsubmit="return confirm('Batalkan transfer ini? Saldo kedua akun akan dikembalikan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn is-danger"
                                    aria-label="Batalkan transfer {{ $transfer->fromAccount->name }} ke {{ $transfer->toAccount->name }}">
                                <x-icon name="trash" size="18" />
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>

{{ $transfers->links('transactions.pagination') }}
@endsection
