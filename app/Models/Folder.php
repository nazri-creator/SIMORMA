<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $table = 'folder';
    protected $primaryKey = 'id_folder';

    protected $fillable = [
        'id_pembuat',
        'nama_folder',
        'jenis_berkas',
        'periode',
        'tanggal_mulai',
        'batas_pengumpulan',
        'catatan'
    ];

    protected function casts(): array
    {
        return ['tanggal_mulai' => 'date', 'batas_pengumpulan' => 'date'];
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'id_pembuat', 'id_pengguna')->withTrashed();
    }
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_folder', 'id_folder');
    }

    public function tujuan()
    {
        return $this->belongsToMany(Lembaga::class, 'folder_tujuan', 'id_folder', 'id_lembaga')->withTimestamps();
    }
    public function scopeUntukLembaga($query, int $idLembaga)
    {
        return $query->whereHas('tujuan', fn($t) => $t->whereKey($idLembaga))
            ->with(['laporan' => fn($l) => $l->where('id_lembaga', $idLembaga)]);
    }

    // Memakai relasi laporan yang sudah difilter per lembaga.
    public function statusLembaga(): string
    {
        if ($this->laporan->isEmpty()) {
            return $this->batas_pengumpulan->copy()->endOfDay()->isPast() ? 'terlambat' : 'belum';
        }

        return match (true) {
            $this->laporan->contains('status_verifikasi', 'ditolak') => 'ditolak',
            $this->laporan->contains('status_verifikasi', 'menunggu') => 'menunggu',
            default => 'diterima',
        };
    }

    public function sisaHari(): int
    {
        return (int) today()->diffInDays($this->batas_pengumpulan, false);
    }

    public function sorotan(): array
    {
        $batas = $this->batas_pengumpulan;
        $mulai = $this->tanggal_mulai;
        $persen = ($mulai && $batas->gt($mulai))
            ? (int) round(min(100, max(0, $mulai->diffInDays(today()) / $mulai->diffInDays($batas) * 100)))
            : 0;

        return [
            'judul' => $this->nama_folder,
            'status' => 'Belum diunggah',
            'baris' => [
                ['calendar', 'Batas ' . $batas->locale('id')->translatedFormat('d F Y')],
                ['folder', 'Jenis: ' . ucfirst($this->jenis_berkas)],
                ['clock', 'Periode ' . $this->periode],
            ],
            'besar' => (string) max(0, $this->sisaHari()),
            'kecil' => 'hari lagi',
            'persen' => $persen,
        ];
    }
}
