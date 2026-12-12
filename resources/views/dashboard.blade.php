@extends('layouts.app')

@section('title', 'Beranda · UangKu')

@section('content')
@php
    $netMonth = $monthlyIncome - $monthlyExpense;
    $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
@endphp

<section class="hero" id="hero" aria-label="Saldo">
    <div class="hero-top">
        <div>
            <div class="hero-hello">Halo,</div>
            <div class="hero-name">{{ auth()->user()->name }}</div>
        </div>
        <span class="brand-mark" aria-hidden="true"><x-icon name="wallet" size="20" /></span>
    </div>

    <div class="hero-label">
        Total Saldo
        <button type="button" class="icon-btn is-light" id="money-toggle"
                aria-label="Sembunyikan saldo" aria-pressed="false">
            <x-icon name="eye" size="18" class="icon-show" />
        </button>
    </div>
    <div class="hero-balance money">{{ $rp($totalBalance) }}</div>
    <div class="hero-sub">dari {{ $totalAccounts }} akun · {{ $totalTransactions }} transaksi</div>
</section>

<nav class="panel quick" aria-label="Aksi cepat">
    <a href="{{ route('transactions.create', ['type' => 'income']) }}">
        <span class="quick-icon is-green"><x-icon name="arrow-up-circle" size="24" /></span>Pemasukan
    </a>
    <a href="{{ route('transactions.create', ['type' => 'expense']) }}">
        <span class="quick-icon is-red"><x-icon name="arrow-down-circle" size="24" /></span>Pengeluaran
    </a>
    <a href="{{ route('transfers.index') }}">
        <span class="quick-icon is-orange"><x-icon name="repeat" size="24" /></span>Transfer
    </a>
    <a href="{{ route('reports.index') }}">
        <span class="quick-icon is-blue"><x-icon name="bar-chart" size="24" /></span>Laporan
    </a>
</nav>

<div class="section-head">
    <h2 class="section-title">{{ now()->translatedFormat('F Y') }}</h2>
</div>
<div class="mini-grid">
    <div class="panel mini">
        <div class="mini-label"><x-icon name="arrow-up-circle" size="16" class="is-income" /> Pemasukan</div>
        <div class="mini-value amount is-income money">{{ $rp($monthlyIncome) }}</div>
    </div>
    <div class="panel mini">
        <div class="mini-label"><x-icon name="arrow-down-circle" size="16" class="is-expense" /> Pengeluaran</div>
        <div class="mini-value amount is-expense money">{{ $rp($monthlyExpense) }}</div>
    </div>
</div>
<div class="panel mini-note">
    Selisih bulan ini:
    <strong class="amount money {{ $netMonth < 0 ? 'is-expense' : 'is-income' }}">{{ $rp($netMonth) }}</strong>
</div>

{{-- Peringatan anggaran --}}
@php
    $over = $budgetStates['over'] ?? 0;
    $warn = $budgetStates['warn'] ?? 0;
@endphp
<a href="{{ route('budgets.index') }}" class="panel budget-alert {{ $over ? 'is-over' : ($warn ? 'is-warn' : '') }}">
    <x-icon :name="$over || $warn ? 'alert-circle' : 'target'" size="20" />
    <span class="list-body">
        @if ($over || $warn)
            <span class="list-title">
                {{ collect([$over ? "$over anggaran terlampaui" : null, $warn ? "$warn hampir habis" : null])->filter()->join(', ') }}
            </span>
            <span class="list-sub">Ketuk untuk melihat rincian anggaran</span>
        @elseif ($budgetStates->isNotEmpty())
            <span class="list-title">Semua anggaran aman</span>
            <span class="list-sub">Ketuk untuk melihat rincian</span>
        @else
            <span class="list-title">Atur anggaran bulanan</span>
            <span class="list-sub">Dapat peringatan sebelum pengeluaran kebablasan</span>
        @endif
    </span>
    <x-icon name="chevron-right" size="18" />
</a>

<div class="section-head">
    <h2 class="section-title">Transaksi Terbaru</h2>
    <a href="{{ route('transactions.index') }}" class="link">Lihat semua</a>
</div>

<section class="panel" aria-label="Transaksi terbaru">
    @if ($recentTransactions->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="inbox" size="26" /></span>
            <strong>Belum ada transaksi</strong>
            <span>Ketuk tombol + untuk mencatat transaksi pertama.</span>
        </div>
    @else
        <ul class="list">
            @foreach ($recentTransactions as $trx)
                <li>@include('transactions._item', ['trx' => $trx, 'showDate' => true])</li>
            @endforeach
        </ul>
    @endif
</section>

{{-- Sembunyikan / tampilkan nominal, diingat di browser --}}
<script>
    (function () {
        var btn = document.getElementById('money-toggle');
        var root = document.querySelector('.app-main');
        function apply(hidden) {
            root.classList.toggle('is-hidden-money', hidden);
            btn.setAttribute('aria-pressed', hidden ? 'true' : 'false');
            btn.setAttribute('aria-label', hidden ? 'Tampilkan saldo' : 'Sembunyikan saldo');
        }
        var hidden = false;
        try { hidden = localStorage.getItem('uangku-hide-money') === '1'; } catch (e) {}
        apply(hidden);
        btn.addEventListener('click', function () {
            hidden = !hidden;
            apply(hidden);
            try { localStorage.setItem('uangku-hide-money', hidden ? '1' : '0'); } catch (e) {}
        });
    })();
</script>
@endsection
