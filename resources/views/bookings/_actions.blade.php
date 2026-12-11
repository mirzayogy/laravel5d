@php
    $isStaff = \App\Support\Access::manageBooking($booking);
    $isOwn = auth()->check() && auth()->id() === $booking->tenant_id;
    $canExtend = in_array($booking->status, ['confirmed', 'active'], true) && ! $booking->extension && ($isStaff || $isOwn);
    $canCancel = in_array($booking->status, ['pending', 'confirmed'], true) && ($isStaff || $isOwn);
@endphp

@if (($isStaff && in_array($booking->status, ['pending', 'confirmed', 'active'], true)) || $canExtend || $canCancel)
    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Tindakan</h3></div>
        <div class="card-body">
            @if ($isStaff && $booking->status === 'pending')
                <form action="{{ route('bookings.confirm', $booking) }}" method="POST" class="mb-3">
                    @csrf
                    <button class="btn btn-success btn-block"><i class="fas fa-check"></i> Konfirmasi Booking</button>
                    <small class="text-muted">Booking juga terkonfirmasi otomatis saat deposit dan sewa pertama lunas.</small>
                </form>
            @endif

            @if ($isStaff && $booking->status === 'confirmed')
                <form action="{{ route('bookings.check-in', $booking) }}" method="POST" class="mb-3">
                    @csrf
                    <button class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt"></i> Check-in</button>
                </form>
            @endif

            @if ($isStaff && $booking->status === 'active')
                <form action="{{ route('bookings.check-out', $booking) }}" method="POST" class="mb-3" onsubmit="return confirm('Proses check-out sekarang?')">
                    @csrf
                    <div class="form-group">
                        <label for="deduction">Potongan deposit (Rp)</label>
                        <input type="number" name="deduction" id="deduction" min="0" step="1000" value="0" class="form-control form-control-sm">
                    </div>
                    <div class="form-group">
                        <label for="notes">Alasan potongan</label>
                        <input type="text" name="notes" id="notes" maxlength="255" class="form-control form-control-sm" placeholder="Opsional">
                    </div>
                    <button class="btn btn-warning btn-block"><i class="fas fa-sign-out-alt"></i> Check-out</button>
                    <small class="text-muted">Sisa deposit dicatat sebagai pembayaran pengembalian.</small>
                </form>
            @endif

            @if ($canExtend)
                <form action="{{ route('bookings.extend', $booking) }}" method="POST" class="mb-3">
                    @csrf
                    <div class="form-group">
                        <label for="extend_duration">Perpanjang ({{ $booking->rental_type === 'monthly' ? 'bulan' : 'hari' }})</label>
                        <input type="number" name="duration" id="extend_duration" min="1" max="60" value="1" class="form-control form-control-sm" required>
                    </div>
                    <button class="btn btn-info btn-block"><i class="fas fa-redo"></i> Perpanjang Sewa</button>
                </form>
            @endif

            @if ($canCancel)
                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                    @csrf
                    <button class="btn btn-outline-danger btn-block"><i class="fas fa-times"></i> Batalkan Booking</button>
                </form>
            @endif
        </div>
    </div>
@endif
