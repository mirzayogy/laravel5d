@props(['user', 'ukuran' => 28])

@if ($user->foto_profil)
    <img src="{{ route('berkas.profil', $user) }}?v={{ $user->updated_at->timestamp }}" alt="Foto {{ $user->name }}"
        class="rounded-circle object-fit-cover" width="{{ $ukuran }}" height="{{ $ukuran }}" />
@else
    <i class="bi bi-person-circle" style="font-size: {{ $ukuran }}px; line-height: 1" aria-hidden="true"></i>
@endif
