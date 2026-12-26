@php $peran = auth()->user()->peran; @endphp

<div class="mt-4 flex flex-col items-center gap-2">
    <form method="POST" action="{{ route($peran . '.foto.simpan') }}" enctype="multipart/form-data">
        @csrf
        <label class="cursor-pointer rounded-xl border border-garis bg-white px-4 py-2 text-sm font-semibold text-hijau transition-colors hover:bg-mint">
            Ganti foto
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="this.form.submit()">
        </label>
    </form>

    @if (\Illuminate\Support\Facades\Storage::disk('local')->exists('foto/' . auth()->user()->id_pengguna))
        <form method="POST" action="{{ route($peran . '.foto.hapus') }}">
            @csrf @method('DELETE')
            <button type="submit" class="text-xs font-semibold text-merah">Hapus foto</button>
        </form>
    @endif

    <p class="text-xs text-redup">JPG, PNG, atau WEBP, maks 2 MB</p>
    @error('foto')
        <p class="text-sm text-merah">{{ $message }}</p>
    @enderror
</div>