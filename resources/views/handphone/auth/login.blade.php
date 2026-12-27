@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="min-h-dvh space-y-3 bg-latar px-4 pb-8 pt-12">
        <div class="rounded-3xl bg-hijau p-5 text-white">
            <span class="grid size-12 place-items-center rounded-xl">
                <img src="{{ asset('assets/img/logo2.png') }}" alt="SIMORMA" class="size-full object-contain">
            </span>
            <h1 class="mt-4 text-2xl font-bold">Masuk ke akun</h1>
            <p class="mt-1 text-sm text-white/80">Gunakan akun yang telah diberikan oleh admin kampus.</p>
        </div>

        <x-ui.alert />

        <form method="POST" action="{{ route('proseslogin') }}" class="space-y-3">
            @csrf

            <div>
                <label class="flex items-center gap-3 rounded-2xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="mail" class="size-5 shrink-0 text-redup" />
                    <span class="min-w-0 flex-1">
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-redup">Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id"
                            autocomplete="username" required class="w-full bg-transparent text-base outline-none">
                    </span>
                </label>
                @error('email')<p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="flex items-center gap-3 rounded-2xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="lock" class="size-5 shrink-0 text-redup" />
                    <div class="min-w-0 flex-1">
                        <label for="password" class="block text-[10px] font-semibold uppercase tracking-wide text-redup">Kata sandi</label>
                        <input id="password" type="password" name="password" placeholder="Masukkan kata sandi"
                            autocomplete="current-password" required class="w-full bg-transparent text-base outline-none">
                    </div>
                    <button type="button" id="lihatSandi" aria-label="Tampilkan kata sandi" aria-pressed="false"
                        class="-mr-2 grid size-11 shrink-0 place-items-center text-redup">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')<p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
            </div>

            <x-ui.tombol type="submit" class="w-full py-4">Masuk</x-ui.tombol>
        </form>

        <div class="rounded-2xl bg-mint p-4">
            <p class="flex items-center gap-2 text-sm font-semibold text-hijau">
                <x-ui.icon nama="lock" class="size-4" />Akun diberikan admin
            </p>
            <p class="mt-1 text-xs text-redup">Tidak ada pendaftaran mandiri. Hubungi admin jika ada kendala login.</p>
        </div>
    </div>
    @include('layouts.partials.wajib-pasang')
@endsection

@push('scripts')
    <script>
        document.getElementById('lihatSandi').addEventListener('click', function () {
            const sandi = document.getElementById('password');
            const tampil = sandi.type === 'password';
            sandi.type = tampil ? 'text' : 'password';
            this.setAttribute('aria-pressed', tampil);
        });
    </script>
@endpush