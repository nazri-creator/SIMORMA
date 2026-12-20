@extends('layouts.app')

@section('title', 'Buat Akun')

@section('content')
    <x-ui.page-header judul="Buat Akun" sub="Kata sandi sementara dibuat otomatis dan ditampilkan sekali setelah disimpan." />

    <x-ui.card class="max-w-xl">
        <form method="POST" action="{{ route('admin.user.store') }}">
            @include('admin.user._form')
        </form>
    </x-ui.card>
@endsection