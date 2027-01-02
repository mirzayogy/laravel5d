@extends('layouts.app')

@section('judul', 'Ubah Pengguna')

@section('content')
    <x-kartu-form :action="route('user.update', $user)" method="PUT" :kembali="route('user.index')">
        @include('user.form')
    </x-kartu-form>
@endsection
