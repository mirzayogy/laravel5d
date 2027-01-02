@extends('layouts.app')

@section('judul', 'Profil Saya')

@section('content')
    <x-kartu-form :action="route('profil.update')" method="PUT" :kembali="route('dashboard')">
        <div class="d-flex align-items-center gap-3 mb-3">
            <x-foto :user="$user" ukuran="96" />
            <div class="flex-grow-1">
                <x-input name="foto_profil" type="file" label="Foto Profil (JPG, PNG, atau WebP, maks. 2 MB)" accept="image/jpeg,image/png,image/webp" />
            </div>
        </div>
        <div class="row">
            <div class="col-md-6"><x-input name="name" label="Nama" :value="$user->name" /></div>
            <div class="col-md-6"><x-input name="no_hp" label="No. HP" :value="$user->no_hp" /></div>
        </div>
        <h2 class="fs-5">Ganti Password (opsional)</h2>
        <div class="row">
            <div class="col-md-4"><x-input name="password_lama" type="password" label="Password Lama" autocomplete="current-password" /></div>
            <div class="col-md-4"><x-input name="password" type="password" label="Password Baru" autocomplete="new-password" /></div>
            <div class="col-md-4"><x-input name="password_confirmation" type="password" label="Ulangi Password Baru" autocomplete="new-password" /></div>
        </div>
    </x-kartu-form>
@endsection
