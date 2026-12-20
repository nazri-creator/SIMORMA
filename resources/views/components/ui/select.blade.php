@props(['label', 'name', 'opsi', 'value' => null, 'kosong' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-redup">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class([
        'w-full rounded-xl border bg-white px-4 py-3 text-sm outline-none transition-colors focus:border-hijau',
        'border-garis' => ! $errors->has($name),
        'border-merah' => $errors->has($name),
    ]) }}>
        @if ($kosong)<option value="">{{ $kosong }}</option>@endif
        @foreach ($opsi as $nilai => $teks)
            <option value="{{ $nilai }}" @selected((string) old($name, $value) === (string) $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)<p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
</div>