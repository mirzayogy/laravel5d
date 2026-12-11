@php
    $isStaff = \App\Support\Access::manageMaintenance($item);
    $isOwnOpen = auth()->check() && auth()->id() === $item->tenant_id && $item->status === 'open';
@endphp

@if ($isStaff || $isOwnOpen)
    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Tindakan</h3></div>
        <div class="card-body">
            @if ($isStaff)
                <p class="mb-2">Ubah status penanganan:</p>
                @foreach (['open' => 'Terbuka', 'in_progress' => 'Diproses', 'resolved' => 'Selesai'] as $value => $text)
                    @if ($item->status !== $value)
                        <form action="{{ route('maintenance-requests.status', $item) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="{{ $value }}">
                            <button class="btn btn-outline-primary btn-block">{{ $text }}</button>
                        </form>
                    @endif
                @endforeach
            @endif

            <a href="{{ route('maintenance-requests.edit', $item) }}" class="btn btn-warning btn-block"><i class="fas fa-edit"></i> Ubah Laporan</a>

            <form action="{{ route('maintenance-requests.destroy', $item) }}" method="POST" class="mt-2" onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-block"><i class="fas fa-trash"></i> Hapus Laporan</button>
            </form>
        </div>
    </div>
@endif
