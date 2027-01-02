@extends('layouts.app')

@section('judul', 'Tambah Tipe Kamar')

@section('content')
    <x-kartu-form :action="route('tipe-kamar.store')" :kembali="route('tipe-kamar.index')">
        @include('tipe-kamar.form')
    </x-kartu-form>
@endsection
