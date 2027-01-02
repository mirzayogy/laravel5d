@extends('layouts.app')

@section('judul', 'Tambah Kamar')

@section('content')
    <x-kartu-form :action="route('kamar.store')" :kembali="route('kamar.index')">
        @include('kamar.form')
    </x-kartu-form>
@endsection
