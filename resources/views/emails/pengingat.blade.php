<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5;">
    <p>Halo, {{ $namaLembaga }}.</p>
    <h2 style="margin: 16px 0 8px;">{{ $judul }}</h2>
    <p>{!! nl2br(e($isi)) !!}</p>
    <p>
        <strong>Folder:</strong> {{ $namaFolder }}<br>
        <strong>Batas pengumpulan:</strong> {{ $batas }}
    </p>
    <p><a href="{{ $url }}" style="color: #1f5a4f;">Buka SIMORMA</a></p>
    <p style="color: #6b7280; font-size: 12px;">Pengingat dari {{ $pengirim }} lewat SIMORMA.</p>
</body>
</html>