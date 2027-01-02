@extends('layouts.app')

@section('judul', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="fs-5">Selamat datang, {{ auth()->user()->name }}</h2>
        </div>
    </div>
@endsection
