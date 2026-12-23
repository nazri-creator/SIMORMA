@extends('layouts.app')

@section('title', 'Tambah Proker')

@section('content')
    <x-ui.page-header judul="Tambah Proker" sub="Lengkapi informasi kegiatan." />

    <x-ui.card class="max-w-2xl">
        <form method="POST" action="{{ route($prefix.'.proker.store') }}">
            @include('ormawa.proker._form')
        </form>
    </x-ui.card>
@endsection