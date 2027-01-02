@extends('layouts.app')

@section('judul', 'Tambah Penghuni')

@section('content')
    <x-kartu-form :action="route('penghuni.store')" :kembali="route('penghuni.index')">
        @include('penghuni.form')
    </x-kartu-form>
@endsection
