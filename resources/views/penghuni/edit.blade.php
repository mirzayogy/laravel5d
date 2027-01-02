@extends('layouts.app')

@section('judul', 'Ubah Penghuni')

@section('content')
    <x-kartu-form :action="route('penghuni.update', $penghuni)" method="PUT" :kembali="route('penghuni.index')">
        @include('penghuni.form')
    </x-kartu-form>
@endsection
