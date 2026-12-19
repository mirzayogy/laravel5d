@php
    $warna = [
        'pending' => 'secondary',
        'paid' => 'info',
        'shipped' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
        'verified' => 'success',
        'rejected' => 'danger',
    ][$status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $warna }}">{{ ucfirst($status) }}</span>
