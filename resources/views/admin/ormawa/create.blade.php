@extends('layouts.app')

@section('title', 'Tambah Lembaga')

@section('content')
    <x-ui.page-header judul="Tambah Lembaga" sub="Lembaga baru bisa dihubungkan ke akun setelah disimpan." />

    <x-ui.card class="max-w-xl">
        <form method="POST" action="{{ route('admin.ormawa.store') }}">
            @include('admin.ormawa._form')
        </form>
    </x-ui.card>
@endsection