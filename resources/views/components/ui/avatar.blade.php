@props(['pengguna'])

@php
    $path = 'foto/' . $pengguna->id_pengguna;
    $disk = \Illuminate\Support\Facades\Storage::disk('local');
@endphp

@if ($disk->exists($path))
    {{-- ?v= supaya browser tidak memakai foto lama --}}
    <img src="{{ route('foto.lihat', $pengguna->id_pengguna) }}?v={{ $disk->lastModified($path) }}"
        alt="Foto {{ $pengguna->nama_pengguna }}" {{ $attributes->class('shrink-0 rounded-full object-cover') }}>
@else
    <span {{ $attributes->class('grid shrink-0 place-items-center rounded-full bg-hijau font-bold text-white') }}>{{ mb_strtoupper($pengguna->inisial) }}</span>
@endif