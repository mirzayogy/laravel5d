<x-input name="name" label="Nama Lomba" :value="$contest->name ?? ''" placeholder="contoh: Piala Walikota Banjarbaru" required />

<div class="row">
    <div class="col-md-6">
        <x-select name="organizer_id" label="Penyelenggara" :options="$organizerOptions" :value="$contest->organizer_id ?? ''" required />
    </div>
    <div class="col-md-6">
        <x-select name="chief_judge_id" label="Juri Ketua" :options="$judgeOptions" :value="$contest->chief_judge_id ?? ''" />
    </div>
    <div class="col-md-6">
        <x-input name="venue" label="Tempat" :value="$contest->venue ?? ''" placeholder="contoh: Lapangan Murjani" required />
    </div>
    <div class="col-md-6">
        <x-input name="city" label="Kota" :value="$contest->city ?? ''" placeholder="contoh: Banjarbaru" required />
    </div>
    <div class="col-md-6">
        <x-input type="date" name="held_on" label="Tanggal Lomba" :value="isset($contest) ? $contest->held_on->format('Y-m-d') : ''" required />
    </div>
    <div class="col-md-6">
        <x-input type="number" name="registration_fee" label="Biaya Pendaftaran (Rp)" :value="$contest->registration_fee ?? 0" min="0" required />
    </div>
</div>

<x-radio name="status" label="Status" :options="\App\Models\Contest::STATUSES" :value="$contest->status ?? 'upcoming'" />
