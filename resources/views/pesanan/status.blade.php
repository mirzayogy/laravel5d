@php
    $warna = [
        'pending' => 'secondary',
        'paid' => 'info',
        'shipped' => 'primary',
        'completed' => 'success',
    ][$status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $warna }}">{{ ucfirst($status) }}</span>
