@extends('layouts.app')

@section('content')
    <div class="col-12"><div class="card mt-3"><div class="card-body">
        <h4>Halo, {{ auth()->user()->name }}</h4>
        <p class="mb-0">Kamu masuk sebagai <strong>{{ auth()->user()->role }}</strong>.</p>
    </div></div></div>
@endsection