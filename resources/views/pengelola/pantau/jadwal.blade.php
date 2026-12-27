@extends('layouts.app')

@section('title', 'Jadwal')

@section('content')
    <x-ui.page-header judul="Jadwal" sub="Deadline pengumpulan berkas" />

    @include('pengelola.pantau._kalender')
@endsection