<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proker extends Model
{
    use SoftDeletes;

    protected $table = 'proker';
    protected $primaryKey = 'id_proker';
    const DELETED_AT = 'dihapus_pada';

    protected $fillable = [
        'id_lembaga',
        'judul_proker',
        'deskripsi',
        'jenis_proker',
        'tanggal_pelaksanaan',
        'anggaran',
        'penanggung_jawab',
        'jumlah_peserta',
        'status',
        'persentase'
    ];

    protected function casts(): array
    {
        return ['tanggal_pelaksanaan' => 'date', 'anggaran' => 'decimal:2'];
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga');
    }
    public function bukti()
    {
        return $this->hasMany(BuktiProker::class, 'id_proker', 'id_proker');
    }
    public function catatan()
    {
        return $this->hasMany(Catatan::class, 'id_proker', 'id_proker');
    }
    const STATUS = ['draft' => 'Draft', 'menunggu' => 'Menunggu', 'berjalan' => 'Berjalan', 'macet' => 'Macet', 'selesai' => 'Selesai'];
    const JENIS = ['mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan'];
    public function labelJenis(): ?string
{
    return self::JENIS[$this->jenis_proker] ?? null;
}

    // jenis => [label, keterangan, minimal diterima, wajib]
    const SLOT_BUKTI = [
        'foto' => ['Foto kegiatan', 'Min. 3 foto', 3, true],
        'daftar_hadir' => ['Daftar hadir peserta', 'PDF atau 1 file', 1, true],
        'nota_keuangan' => ['Nota & laporan keuangan', 'Minimal 1 berkas', 1, true],
        'lainnya' => ['Video / dokumentasi lain', 'Tidak wajib', 1, false],
    ];

    public function slotBukti(): array
    {
        $bukti = $this->loadMissing('bukti')->bukti->groupBy('jenis_bukti');

        return collect(self::SLOT_BUKTI)->map(function ($s, $jenis) use ($bukti) {
            [$label, $ket, $min, $wajib] = $s;
            $item = $bukti->get($jenis, collect());
            $diterima = $item->where('status_verifikasi', 'diterima')->count();

            return [
                'label' => $label,
                'ket' => $ket,
                'wajib' => $wajib,
                'jumlah' => $item->count(),
                'status' => match (true) {
                    $item->isEmpty() => $wajib ? 'belum' : 'opsional',
                    $diterima >= $min => 'diterima',
                    $item->contains('status_verifikasi', 'menunggu') => 'menunggu',
                    default => 'ditolak',
                },
            ];
        })->all();
    }

    public function buktiWajibLengkap(): bool
    {
        return collect($this->slotBukti())->where('wajib', true)->every(fn($s) => $s['status'] === 'diterima');
    }

    // Asumsi rumus progres; ubah di sini kalau aturannya beda.
    public function hitungPersentase(): int
    {
        $wajib = collect($this->slotBukti())->where('wajib', true);
        $lengkap = $wajib->where('status', 'diterima')->count();

        return match ($this->status) {
            'draft' => 10,
            'menunggu' => 30,
            'selesai' => 100,
            default => 40 + (int) round(($wajib->count() ? $lengkap / $wajib->count() : 0) * 50),
        };
    }
}
