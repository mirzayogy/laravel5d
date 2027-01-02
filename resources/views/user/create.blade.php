@extends('layouts.app')

@section('judul', 'Tambah Pengguna')

@section('content')
    <x-kartu-form :action="route('user.store')" :kembali="route('user.index')">
        @include('user.form')
    </x-kartu-form>
@endsection
