@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    {{-- Desktop dua kolom. Responsif menyusul: panel kiri disembunyikan di layar kecil. --}}
    <div class="grid min-h-screen grid-cols-2">
        <section class="relative flex flex-col justify-between overflow-hidden bg-hijau p-14 text-white">
            <span class="absolute -right-28 -top-28 size-96 rounded-full bg-white/5"></span>
            <span class="absolute -bottom-32 -left-20 size-80 rounded-full bg-white/5"></span>

            <div class="relative flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-white text-base font-bold text-hijau">SM</span>
                <span class="text-lg font-bold tracking-wide">SIMORMA</span>
            </div>

            <div class="relative max-w-lg">
                <h1 class="text-4xl font-bold leading-tight">Kelola proker dan kumpulkan berkas tepat waktu.</h1>
                <ul class="mt-8 space-y-4 text-white/90">
                    <li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-lg bg-white/15"><x-ui.icon nama="folder" class="size-5" /></span>Folder pengumpulan dari BEM dan DPM</li>
                    <li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-lg bg-white/15"><x-ui.icon nama="target" class="size-5" /></span>Proker lengkap dengan bukti dokumentasi</li>
                    <li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-lg bg-white/15"><x-ui.icon nama="bell" class="size-5" /></span>Pengingat deadline otomatis</li>
                </ul>
            </div>

            <p class="relative text-sm text-white/70">Akun dibuat oleh admin kampus.</p>
        </section>

        <section class="flex items-center justify-center p-14">
            <div class="w-full max-w-md">
                <h2 class="text-3xl font-bold">Masuk ke akun</h2>
                <p class="mt-2 text-sm text-redup">Gunakan akun yang diberikan oleh admin.</p>

                <form method="POST" action="{{ route('proseslogin') }}" class="mt-8 space-y-4">
                    @csrf
                    <x-ui.field label="Email" name="email" type="email" ikon="mail" placeholder="nama@kampus.ac.id" autocomplete="username" autofocus />
                    <x-ui.field label="Kata sandi" name="password" type="password" ikon="lock" placeholder="Masukkan kata sandi" autocomplete="current-password" />
                    <x-ui.tombol type="submit" class="w-full">Masuk</x-ui.tombol>
                </form>

                <div class="mt-6 flex items-start gap-3 rounded-xl bg-mint p-4 text-sm text-hijau">
                    <x-ui.icon nama="lock" class="mt-0.5 size-4 shrink-0" />
                    <p>Tidak ada pendaftaran mandiri. Hubungi admin jika ada kendala masuk.</p>
                </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-demo]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                document.getElementById('email').value = tombol.dataset.email;
                document.getElementById('password').value = tombol.dataset.sandi;
            });
        });
    </script>
@endpush
