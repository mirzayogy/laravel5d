@extends('layouts.app')

@section('judul', 'Pengguna')

@section('content')
    <x-tabel cari="Cari nama, email, atau no. HP" judul="Daftar Pengguna" :data="$semuaUser" :tambah="route('user.create')" :kolom="['Nama', 'Email', 'No. HP', 'Role', 'Opsi']">
        @foreach ($semuaUser as $user)
            <tr>
                <td>{{ $semuaUser->firstItem() + $loop->index }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->no_hp ?? '-' }}</td>
                <td><x-status :nilai="$user->role" /></td>
                <td class="text-end">
                    @can('update', $user)
                        <x-aksi rute="user" :data="$user" :nama="$user->name" :hapus="auth()->user()->can('delete', $user)" />
                    @endcan
                </td>
            </tr>
        @endforeach
    </x-tabel>
@endsection
