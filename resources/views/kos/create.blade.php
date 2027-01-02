@extends('layouts.app')

@section('judul', 'Tambah Kos')

@section('content')
    <x-kartu-form :action="route('kos.store')" :kembali="route('kos.index')">
        @include('kos.form')
    </x-kartu-form>
@endsection
