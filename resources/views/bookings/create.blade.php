@extends('layouts.app')
@use('App\Support\Label')

@section('title', 'Booking Baru')

@section('content')
<div class="card">
    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label for="tenant_id">Penghuni</label>
                @if (auth()->user()?->isTenant())
                    <input type="hidden" name="tenant_id" id="tenant_id" value="{{ $tenants->first()->id }}" data-gender="{{ $tenants->first()->profile->gender }}">
                    <input type="text" class="form-control" value="{{ $tenants->first()->name }}" disabled>
                @else
                    <select name="tenant_id" id="tenant_id" class="form-control" required>
                        <option value="">-- Pilih penghuni --</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}" data-gender="{{ $tenant->profile->gender }}" @selected((string) old('tenant_id') === (string) $tenant->id)>
                                {{ $tenant->name }} ({{ Label::text('gender', $tenant->profile->gender) }})
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Hanya penghuni dengan profil lengkap. Penghuni hanya dapat memesan kos yang sesuai jenis kelaminnya.</small>
                @endif
            </div>

            <div class="form-group">
                <label for="room_id">Kamar</label>
                <select name="room_id" id="room_id" class="form-control" required>
                    <option value="">-- Pilih kamar --</option>
                    @foreach ($rooms as $propertyName => $group)
                        <optgroup label="{{ $propertyName }} ({{ Label::text('kost_type', $group->first()->property->gender_type) }})" data-kost-type="{{ $group->first()->property->gender_type }}">
                            @foreach ($group as $room)
                                <option value="{{ $room->id }}" data-day="{{ (float) $room->price_per_day }}" data-month="{{ (float) $room->price_per_month }}"
                                        @selected((string) old('room_id', $selectedRoom) === (string) $room->id)>
                                    Kamar {{ $room->room_number }} - {{ Label::rupiah($room->price_per_day) }}/hari, {{ Label::rupiah($room->price_per_month) }}/bulan
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Sewa</label><br>
                @include('partials.radio', ['name' => 'rental_type', 'options' => Label::options('rental_type'), 'current' => 'monthly'])
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" min="{{ today()->toDateString() }}" value="{{ old('start_date', today()->toDateString()) }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="duration">Durasi (hari atau bulan sesuai jenis sewa)</label>
                    <input type="number" name="duration" id="duration" min="1" max="60" class="form-control" value="{{ old('duration', 1) }}" required>
                </div>
            </div>

            <div class="alert alert-info mb-0">
                Estimasi total: <strong id="estimate">-</strong><br>
                <small>Harga dikunci saat booking dibuat. Sewa bulanan ditagih dengan deposit dan satu pembayaran sewa per bulan, sewa harian ditagih satu kali tanpa deposit. Booking dibatalkan otomatis jika tidak dibayar dalam batas waktu.</small>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Buat Booking</button>
            <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const room = document.getElementById('room_id');
        const duration = document.getElementById('duration');
        const out = document.getElementById('estimate');
        const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        // Tampilkan hanya kos yang sesuai jenis kelamin penghuni terpilih
        const tenant = document.getElementById('tenant_id');
        function filterRooms() {
            const sel = tenant.tagName === 'SELECT' ? tenant.options[tenant.selectedIndex] : tenant;
            const gender = sel ? sel.dataset.gender : '';
            room.querySelectorAll('optgroup').forEach(g => {
                const hide = gender && g.dataset.kostType !== gender;
                g.hidden = hide;
                g.disabled = hide;
            });
            const current = room.options[room.selectedIndex];
            if (current && current.parentElement.tagName === 'OPTGROUP' && current.parentElement.disabled) {
                room.value = '';
            }
            calc();
        }

        function calc() {
            const opt = room.options[room.selectedIndex];
            const type = document.querySelector('input[name=rental_type]:checked');
            const d = parseInt(duration.value || 0, 10);

            if (!opt || !opt.dataset.day || !type || !d) { out.textContent = '-'; return; }

            const rate = parseFloat(type.value === 'monthly' ? opt.dataset.month : opt.dataset.day);
            const deposit = type.value === 'monthly' ? rate : 0;
            out.textContent = rupiah(rate * d) + (deposit ? ' + deposit ' + rupiah(deposit) : '');
        }

        tenant.addEventListener('change', filterRooms);
        room.addEventListener('change', calc);
        duration.addEventListener('input', calc);
        document.querySelectorAll('input[name=rental_type]').forEach(el => el.addEventListener('change', calc));
        filterRooms();
    })();
</script>
@endpush