@extends('layouts.app')

@section('judul', 'Ubah Kos')

@section('content')
    <x-kartu-form :action="route('kos.update', $kos)" method="PUT" :kembali="route('kos.index')">
        @include('kos.form')
    </x-kartu-form>
@endsection
