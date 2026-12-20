@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
    <x-ui.page-header judul="Edit Akun" :sub="$pengguna->email" />

    <x-ui.card class="max-w-xl">
        <form method="POST" action="{{ route('admin.user.update', $pengguna) }}">
            @method('PUT')
            @include('admin.user._form')
        </form>
    </x-ui.card>
@endsection