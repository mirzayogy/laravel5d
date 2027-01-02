<div class="row">
    <div class="col-md-6"><x-input name="name" label="Nama" :value="$user->name ?? null" /></div>
    <div class="col-md-6"><x-input name="email" label="Email" type="email" :value="$user->email ?? null" /></div>
</div>
<div class="row">
    <div class="col-md-6"><x-input name="no_hp" label="No. HP" :value="$user->no_hp ?? null" /></div>
    @empty($user)
        <div class="col-md-6">
            <x-select name="role" label="Role" :pilihan="['pemilik' => 'Pemilik', 'pengelola' => 'Pengelola']" />
        </div>
    @endempty
</div>
<div class="row">
    <div class="col-md-6">
        <x-input name="password" type="password" :label="isset($user) ? 'Password (kosongkan bila tidak diganti)' : 'Password'" autocomplete="new-password" />
    </div>
    <div class="col-md-6">
        <x-input name="password_confirmation" type="password" label="Ulangi Password" autocomplete="new-password" />
    </div>
</div>
