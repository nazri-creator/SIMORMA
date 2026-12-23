@extends('layouts.app')

@section('title', 'Edit Proker')

@section('content')
    <x-ui.page-header judul="Edit Proker" :sub="$proker->judul_proker" />

    <x-ui.card class="max-w-2xl">
        <form method="POST" action="{{ route($prefix.'.proker.update', $proker) }}">
            @method('PUT')
            @include('ormawa.proker._form')
        </form>
    </x-ui.card>
@endsection