@extends('layouts.app')

@section('title', 'Tambah Lembaga')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">Lembaga baru bisa dihubungkan ke akun setelah disimpan.</p>
        <x-ui.card>
            <form method="POST" action="{{ route('admin.ormawa.store') }}">
                @include('admin.ormawa._form')
            </form>
        </x-ui.card>
    </div>
@endsection