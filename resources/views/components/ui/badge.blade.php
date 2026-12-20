@props(['status' => 'draf'])

@php
    $warna = [
        'menunggu' => 'bg-amber-100 text-amber-700',
        'diterima' => 'bg-green-100 text-green-700',
        'ditolak' => 'bg-red-100 text-red-600',
        'berjalan' => 'bg-green-100 text-green-700',
        'selesai' => 'bg-mint text-hijau',
        'terlambat' => 'bg-red-100 text-red-600',
        'belum' => 'bg-amber-100 text-amber-700',
        'draf' => 'bg-slate-100 text-redup',
        'aktif' => 'bg-green-100 text-green-700',
        'nonaktif' => 'bg-slate-100 text-redup',
        'draft' => 'bg-slate-100 text-redup',
        'macet' => 'bg-red-100 text-red-600',
    ];
    $label = ['belum' => 'Belum diunggah'][$status] ?? ucfirst($status);
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold', $warna[$status] ?? $warna['draf']]) }}>{{ $slot->isEmpty() ? $label : $slot }}</span>