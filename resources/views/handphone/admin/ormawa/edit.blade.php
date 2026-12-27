@extends('layouts.app')

@section('title', 'Edit Lembaga')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">{{ $lembaga->nama_lembaga }}</p>
        <x-ui.card>
            <form method="POST" action="{{ route('admin.ormawa.update', $lembaga) }}">
                @method('PUT')
                @include('admin.ormawa._form')
            </form>
        </x-ui.card>
    </div>
@endsection