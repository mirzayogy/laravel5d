<x-input name="name" label="Nama" :value="$user->name ?? ''" required />
<x-input type="email" name="email" label="Email" :value="$user->email ?? ''" placeholder="contoh: budi@example.com" required />
<x-radio name="level" label="Level" :options="\App\Models\User::LEVELS" :value="$user->level ?? 'owner'" />

<div class="row">
    <div class="col-md-6">
        <x-input type="password" name="password" label="Password" autocomplete="new-password" :required="! isset($user)" />
    </div>
    <div class="col-md-6">
        <x-input type="password" name="password_confirmation" label="Ulangi Password" autocomplete="new-password" :required="! isset($user)" />
    </div>
</div>
@isset($user)
    <p class="form-text">Kosongkan password jika tidak ingin menggantinya.</p>
@endisset
