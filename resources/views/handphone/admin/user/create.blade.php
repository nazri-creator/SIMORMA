@extends('layouts.app')

@section('title', 'Buat Akun')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">Kata sandi sementara dibuat otomatis dan ditampilkan sekali setelah disimpan.</p>
        <x-ui.card>
            <form method="POST" action="{{ route('admin.user.store') }}">
                @include('admin.user._form')
            </form>
        </x-ui.card>
    </div>
@endsection