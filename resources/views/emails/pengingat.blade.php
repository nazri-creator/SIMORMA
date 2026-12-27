<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f3f5f4;font-family:Arial,sans-serif;color:#1f2937;line-height:1.5;">
    <table role="presentation" width="100%" style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;padding:24px;">
        <tr><td>
            <p style="margin:0 0 4px;color:#1f5a4f;font-weight:bold;">SIMORMA</p>
            <p style="margin:0 0 16px;">Halo, {{ $namaLembaga }}.</p>
            <h2 style="margin:0 0 8px;font-size:18px;">{{ $judul }}</h2>
            <p style="margin:0 0 16px;">{!! nl2br(e($isi)) !!}</p>
            <p style="margin:0 0 20px;padding:12px 16px;background:#e3efea;border-radius:12px;font-size:14px;">
                <strong>Folder:</strong> {{ $namaFolder }}<br>
                <strong>Batas pengumpulan:</strong> {{ $batas }}
            </p>
            <a href="{{ $url }}" style="display:inline-block;padding:12px 20px;background:#1f5a4f;color:#ffffff;text-decoration:none;border-radius:12px;font-weight:bold;">Buka SIMORMA</a>
            <p style="margin:20px 0 0;color:#6b7280;font-size:12px;">Pengingat dari {{ $pengirim }} lewat SIMORMA.</p>
        </td></tr>
    </table>
</body>
</html>