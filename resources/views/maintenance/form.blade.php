@extends('layouts.app')
@use('App\Support\Label')

@section('title', $item->exists ? 'Ubah Laporan Kerusakan' : 'Buat Laporan Kerusakan')

@section('content')
<div class="card">
    <form action="{{ $item->exists ? route('maintenance-requests.update', $item) : route('maintenance-requests.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            @if ($item->exists)
                <div class="form-group">
                    <label>Kamar</label>
                    <input type="text" class="form-control" value="{{ $item->room->property->name }} / {{ $item->room->room_number }}" disabled>
                </div>
            @else
                @if (auth()->user()?->isTenant())
                    <input type="hidden" name="tenant_id" value="{{ $tenants->first()->id }}">
                @else
                    <div class="form-group">
                        <label for="tenant_id">Pelapor (penghuni)</label>
                        <select name="tenant_id" id="tenant_id" class="form-control" required>
                            <option value="">-- Pilih penghuni --</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant->id }}" data-rooms="{{ json_encode($activeRooms->get($tenant->id, [])) }}" @selected((string) old('tenant_id') === (string) $tenant->id)>{{ $tenant->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <label for="room_id">Kamar</label>
                    <select name="room_id" id="room_id" class="form-control" required>
                        <option value="">-- Pilih kamar --</option>
                        @foreach ($rooms as $propertyName => $group)
                            <optgroup label="{{ $propertyName }}">
                                @foreach ($group as $room)
                                    <option value="{{ $room->id }}" @selected((string) old('room_id', $item->room_id) === (string) $room->id)>Kamar {{ $room->room_number }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Kamar terisi otomatis sesuai kamar yang sedang disewa penghuni.</small>
                </div>
            @endif

            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: AC rusak, pipa bocor" value="{{ old('title', $item->title) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Prioritas</label><br>
                @include('partials.radio', ['name' => 'priority', 'options' => Label::options('priority'), 'current' => $item->priority])
            </div>

            @if ($item->exists && \App\Support\Access::manageMaintenance($item))
                <div class="form-group">
                    <label>Status Penanganan</label><br>
                    @include('partials.radio', ['name' => 'status', 'options' => Label::options('request_status'), 'current' => $item->status])
                </div>
            @endif

            <div class="form-group">
                <label for="photos">Foto Kerusakan (maks. 5 file, 2 MB per file)</label>
                <input type="file" name="photos[]" id="photos" class="form-control-file" accept="image/*" multiple>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('maintenance-requests.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@if ($item->exists)
    @include('partials.image-manager', ['model' => $item])
@endif
@endsection

@if (! $item->exists)
@push('scripts')
<script>
(function () {
    var tenant = document.getElementById('tenant_id');
    var room = document.getElementById('room_id');
    if (!room) return;

    // Hanya kamar yang disewa pelapor yang tampil; jika hanya satu, langsung dipilih.
    function filterRooms() {
        var allowed = null;
        if (tenant && tenant.tagName === 'SELECT') {
            var opt = tenant.options[tenant.selectedIndex];
            allowed = opt && opt.value ? JSON.parse(opt.dataset.rooms || '[]') : [];
        } else {
            allowed = Array.prototype.map.call(room.querySelectorAll('option[value]'), function (o) { return o.value ? parseInt(o.value, 10) : null; }).filter(Boolean);
        }

        var visible = [];
        Array.prototype.forEach.call(room.querySelectorAll('option[value]'), function (o) {
            if (!o.value) return;
            var ok = allowed.indexOf(parseInt(o.value, 10)) !== -1;
            o.hidden = !ok;
            o.disabled = !ok;
            if (ok) visible.push(o);
        });
        Array.prototype.forEach.call(room.querySelectorAll('optgroup'), function (g) {
            var any = Array.prototype.some.call(g.querySelectorAll('option'), function (o) { return !o.disabled; });
            g.hidden = !any;
            g.disabled = !any;
        });

        var current = room.options[room.selectedIndex];
        if (!current || current.disabled || !current.value) {
            room.value = visible.length === 1 ? visible[0].value : '';
        }
    }

    if (tenant && tenant.tagName === 'SELECT') tenant.addEventListener('change', filterRooms);
    filterRooms();
})();
</script>
@endpush
@endif
