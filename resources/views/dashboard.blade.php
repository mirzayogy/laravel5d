@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    @include('layouts.components.content-header', ['title' => 'Dashboard'])
@endsection

@section('content')
    @include('layouts.components.badge', ['label' => 'Burung', 'value' => $birds, 'icon' => 'bi-feather', 'color' => 'primary'])
    @include('layouts.components.badge', ['label' => 'Lomba', 'value' => $contests, 'icon' => 'bi-trophy-fill', 'color' => 'warning'])
    @include('layouts.components.badge', ['label' => 'Spesies', 'value' => $species, 'icon' => 'bi-tags-fill', 'color' => 'success'])
    @include('layouts.components.badge', ['label' => 'Penyelenggara', 'value' => $organizers, 'icon' => 'bi-building-fill', 'color' => 'danger'])
@endsection
