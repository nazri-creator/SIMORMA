@extends('layouts.app')

@section('title', 'Edit Proker')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">{{ $proker->judul_proker }}</p>
        <x-ui.card>
            <form method="POST" action="{{ route($prefix.'.proker.update', $proker) }}">
                @method('PUT')
                @include('ormawa.proker._form')
            </form>
        </x-ui.card>
    </div>
@endsection