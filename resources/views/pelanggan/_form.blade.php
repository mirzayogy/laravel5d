@php
    $member = $pelanggan->kartuMember ?? null;
    $aktifkanMember = (bool) old('aktifkan_member', $member ? 1 : 0);
@endphp

<div class="row g-3">
    <div class="col-md-3">
        <label for="kode_pelanggan" class="form-label">Kode Pelanggan</label>
        <input type="text" id="kode_pelanggan" name="kode_pelanggan"
            value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan ?? '') }}"
            class="form-control @error('kode_pelanggan') is-invalid @enderror" placeholder="Otomatis jika kosong">
        @error('kode_pelanggan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-5">
        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror" required maxlength="100">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="no_hp" class="form-label">Nomor HP <span class="text-danger">*</span></label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
            class="form-control tabular-nums @error('no_hp') is-invalid @enderror" required maxlength="20">
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="2" class="form-control">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <hr class="my-1">
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" id="aktifkan_member" name="aktifkan_member" value="1"
                aria-controls="member-fields-wrapper" aria-expanded="{{ $aktifkanMember ? 'true' : 'false' }}" @checked($aktifkanMember)>
            <label class="form-check-label fw-semibold" for="aktifkan_member">Aktifkan Kartu Member</label>
        </div>
    </div>

    <div class="col-12 {{ $aktifkanMember ? '' : 'd-none' }}" id="member-fields-wrapper">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="member_level" class="form-label">Level Member</label>
                <select id="member_level" name="member_level" class="form-select">
                    @foreach (['reguler' => 'Reguler (0%)', 'silver' => 'Silver (10%)', 'gold' => 'Gold (15%)'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('member_level', $member->level ?? 'reguler') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="member_diskon" class="form-label">Diskon (%)</label>
                <input type="number" min="0" max="50" id="member_diskon" name="member_diskon"
                    value="{{ old('member_diskon', $member->diskon_persen ?? '') }}" class="form-control tabular-nums" placeholder="Otomatis level">
            </div>
            <div class="col-md-3">
                <label for="member_poin" class="form-label">Poin</label>
                <input type="number" min="0" id="member_poin" name="member_poin"
                    value="{{ old('member_poin', $member->poin ?? 0) }}" class="form-control tabular-nums">
            </div>
            <div class="col-md-3">
                <label for="member_berlaku_hingga" class="form-label">Berlaku Hingga</label>
                <input type="date" id="member_berlaku_hingga" name="member_berlaku_hingga"
                    value="{{ old('member_berlaku_hingga', $member?->berlaku_hingga?->format('Y-m-d') ?? now()->addYear()->format('Y-m-d')) }}"
                    class="form-control">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('aktifkan_member');
    const wrapper = document.getElementById('member-fields-wrapper');
    const levelSel = document.getElementById('member_level');
    const diskonInput = document.getElementById('member_diskon');
    if (!toggle || !wrapper) return;

    const defaults = { reguler: 0, silver: 10, gold: 15 };

    const sync = () => {
        wrapper.classList.toggle('d-none', !toggle.checked);
        toggle.setAttribute('aria-expanded', String(toggle.checked));
    };

    toggle.addEventListener('change', sync);
    if (levelSel && diskonInput) {
        levelSel.addEventListener('change', () => {
            diskonInput.value = defaults[levelSel.value] ?? 0;
        });
    }
    sync();
});
</script>
@endpush
