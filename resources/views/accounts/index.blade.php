@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
@php
    $typeLabels = ['cash' => 'Cash', 'bank' => 'Bank', 'e-wallet' => 'E-Wallet'];
    $totalSaldo = $accounts->sum('balance');
@endphp

<section class="panel wallet-card" aria-label="Total saldo">
    <div class="mini-label">Total saldo dari {{ $accounts->count() }} akun</div>
    <div class="hero-balance">{{ $totalSaldo < 0 ? '-' : '' }}Rp {{ number_format(abs($totalSaldo), 0, ',', '.') }}</div>
</section>

<section class="panel" aria-label="Daftar akun">
    @if ($accounts->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="wallet" size="26" /></span>
            <strong>Belum ada akun</strong>
            <span>Buat akun pertama Anda (cash, bank, atau e-wallet).</span>
        </div>
    @else
        <ul class="list">
            @foreach ($accounts as $account)
                @php $slug = \Illuminate\Support\Str::slug($account->type); @endphp
                <li>
                    <a href="{{ route('accounts.edit', $account) }}" class="list-item"
                       aria-label="{{ $account->name }}, saldo Rp {{ number_format($account->balance, 0, ',', '.') }}. Ketuk untuk mengubah">
                        <span class="avatar type-{{ $slug }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                        <span class="list-body">
                            <span class="list-title">{{ $account->name }}</span>
                            <span class="list-sub">{{ $typeLabels[$slug] ?? $account->type }}</span>
                        </span>
                        <span class="amount {{ $account->balance < 0 ? 'is-expense' : '' }}">
                            {{ $account->balance < 0 ? '-' : '' }}Rp {{ number_format(abs($account->balance), 0, ',', '.') }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>

<a href="{{ route('accounts.create') }}" class="btn btn-block" style="margin-top: 16px;">
    <x-icon name="plus" size="18" /> Tambah Akun
</a>
@endsection
