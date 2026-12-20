<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #12312b; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d5dedb; padding: 6px 10px; text-align: left; }
        th { background: #e3efea; }
    </style>
</head>
<body>
    <h1>Laporan SIMORMAWA</h1>
    <p>{{ $d['label'] }} · {{ $d['nama_lembaga'] }}</p>
    <table>
        <tr><th>Proker</th><td>{{ $d['proker'] }}</td></tr>
        <tr><th>Berkas diterima</th><td>{{ $d['diterima'] }}</td></tr>
    </table>
    <table>
        <tr><th>Bulan</th><th>Berkas masuk {{ $d['tahun'] }}</th></tr>
        @foreach ($d['bulan'] as $i => $bulan)
            <tr><td>{{ $bulan }}</td><td>{{ $d['berkas_per_bulan'][$i] }}</td></tr>
        @endforeach
    </table>
</body>
</html>