@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ($ringkasan as $label => $jumlah)
            <div class="col-md-4">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3>{{ $jumlah }}</h3>
                        <p>{{ $label }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
