@props(['lembaga'])

@php
    // Foto lembaga = foto akun lembaga tersebut.
    $akun = $lembaga->pengguna->first(fn ($p) => $p->status_aktif
        && \Illuminate\Support\Facades\Storage::disk('local')->exists('foto/' . $p->id_pengguna));
@endphp

@if ($akun)
    <x-ui.avatar :pengguna="$akun" {{ $attributes }} />
@else
    <span {{ $attributes->class('grid shrink-0 place-items-center rounded-full bg-biru font-bold text-white') }}>
        {{ mb_strtoupper(collect(explode(' ', $lembaga->nama_lembaga))->map(fn ($k) => mb_substr($k, 0, 1))->take(2)->join('')) }}
    </span>
@endif