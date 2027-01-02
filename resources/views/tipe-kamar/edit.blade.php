@extends('layouts.app')

@section('judul', 'Ubah Tipe Kamar')

@section('content')
    <x-kartu-form :action="route('tipe-kamar.update', $tipeKamar)" method="PUT" :kembali="route('tipe-kamar.index')">
        @include('tipe-kamar.form')
    </x-kartu-form>
@endsection
