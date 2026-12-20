@extends('layouts.app')

@section('title', 'Edit Lembaga')

@section('content')
    <x-ui.page-header judul="Edit Lembaga" :sub="$lembaga->nama_lembaga" />

    <x-ui.card class="max-w-xl">
        <form method="POST" action="{{ route('admin.ormawa.update', $lembaga) }}">
            @method('PUT')
            @include('admin.ormawa._form')
        </form>
    </x-ui.card>
@endsection