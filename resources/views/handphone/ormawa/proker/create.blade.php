@extends('layouts.app')

@section('title', 'Tambah Proker')

@section('content')
    <div class="pt-3">
        <x-ui.card>
            <form method="POST" action="{{ route($prefix.'.proker.store') }}">
                @include('ormawa.proker._form')
            </form>
        </x-ui.card>
    </div>
@endsection