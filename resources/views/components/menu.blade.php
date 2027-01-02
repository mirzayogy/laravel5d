@props(['rute', 'ikon', 'aktif' => null, 'target' => null])

<li class="nav-item">
    <a href="{{ route($rute) }}" @if ($target) target="{{ $target }}" @endif
        class="nav-link {{ request()->routeIs($aktif ?? $rute) ? 'active' : '' }}">
        <i class="nav-icon bi {{ $ikon }}"></i>
        <p>{{ $slot }}</p>
    </a>
</li>
