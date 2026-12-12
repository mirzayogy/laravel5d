@extends('layouts.app')

@section('title', 'Saya')

@section('content')
@php $user = auth()->user(); @endphp

<section class="panel profile">
    <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
    <div class="list-body">
        <div class="list-title">{{ $user->name }}</div>
        <div class="list-sub">{{ $user->phone }}</div>
    </div>
</section>

<ul class="panel list">
    <li>
        <a href="{{ route('categories.index') }}" class="list-item">
            <span class="cat-icon" aria-hidden="true"><x-icon name="tag" /></span>
            <span class="list-body"><span class="list-title">Kelola Kategori</span></span>
            <x-icon name="chevron-right" size="18" />
        </a>
    </li>
    <li>
        <a href="{{ route('budgets.index') }}" class="list-item">
            <span class="cat-icon" aria-hidden="true"><x-icon name="target" /></span>
            <span class="list-body"><span class="list-title">Anggaran</span></span>
            <x-icon name="chevron-right" size="18" />
        </a>
    </li>
    <li>
        <a href="{{ route('reports.index') }}" class="list-item">
            <span class="cat-icon" aria-hidden="true"><x-icon name="bar-chart" /></span>
            <span class="list-body"><span class="list-title">Laporan</span></span>
            <x-icon name="chevron-right" size="18" />
        </a>
    </li>
    <li>
        <a href="{{ route('transfers.index') }}" class="list-item">
            <span class="cat-icon" aria-hidden="true"><x-icon name="repeat" /></span>
            <span class="list-body"><span class="list-title">Riwayat Transfer</span></span>
            <x-icon name="chevron-right" size="18" />
        </a>
    </li>
    <li>
        <button type="button" id="theme-toggle" class="list-item menu-row theme-toggle" aria-pressed="false">
            <span class="cat-icon" aria-hidden="true"><x-icon name="moon" class="icon-moon" /><x-icon name="sun" class="icon-sun" /></span>
            <span class="list-body"><span class="list-title">Mode Gelap</span></span>
            <span class="list-sub" id="theme-state">Mati</span>
        </button>
    </li>
    <li>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">
            @csrf
            <button type="submit" class="list-item menu-row is-danger">
                <span class="cat-icon expense" aria-hidden="true"><x-icon name="log-out" /></span>
                <span class="list-body"><span class="list-title">Keluar</span></span>
            </button>
        </form>
    </li>
</ul>

<script>
    (function () {
        var btn = document.getElementById('theme-toggle');
        var state = document.getElementById('theme-state');
        var root = document.documentElement;
        function sync() {
            var dark = root.getAttribute('data-theme') === 'dark';
            btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
            state.textContent = dark ? 'Aktif' : 'Mati';
        }
        sync();
        btn.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('uangku-theme', next); } catch (e) {}
            sync();
        });
    })();
</script>
@endsection
