@extends('layouts.app')

@section('judul', 'Ubah Kamar')

@section('content')
    <x-kartu-form :action="route('kamar.update', $kamar)" method="PUT" :kembali="route('kamar.index')">
        @include('kamar.form')
    </x-kartu-form>
@endsection
