<div class="row">
    <div class="col-md-6"><x-input name="name" label="Nama Lengkap" :value="$penghuni->user->name ?? null" /></div>
    <div class="col-md-6"><x-input name="nik" label="NIK" :value="$penghuni->nik ?? null" maxlength="16" inputmode="numeric" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="email" label="Email" :value="$penghuni->user->email ?? null" type="email" /></div>
    <div class="col-md-6"><x-input name="no_hp" label="No. HP" :value="$penghuni->user->no_hp ?? null" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="password" type="password" :label="isset($penghuni) ? 'Password (kosongkan bila tidak diganti)' : 'Password'" autocomplete="new-password" /></div>
    <div class="col-md-6"><x-input name="pekerjaan" label="Pekerjaan" :value="$penghuni->pekerjaan ?? null" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="kontak_darurat_nama" label="Nama Kontak Darurat" :value="$penghuni->kontak_darurat_nama ?? null" /></div>
    <div class="col-md-6"><x-input name="kontak_darurat_hp" label="No. HP Kontak Darurat" :value="$penghuni->kontak_darurat_hp ?? null" /></div>
</div>
<x-input name="foto_ktp" type="file" label="Foto KTP (JPG, PNG, atau WebP, maks. 2 MB)" accept="image/jpeg,image/png,image/webp" />
@if ($penghuni->foto_ktp ?? null)
    <a href="{{ route('berkas.ktp', $penghuni) }}" target="_blank"><i class="bi bi-image me-1"></i> Lihat KTP tersimpan</a>
@endif
