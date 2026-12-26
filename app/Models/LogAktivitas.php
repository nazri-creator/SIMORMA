<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    protected $fillable = ['id_pengguna', 'aksi', 'objek', 'id_objek', 'keterangan', 'ip_address', 'waktu'];

    protected function casts(): array
    {
        return ['waktu' => 'datetime'];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna')->withTrashed();
    }

    // Ikon di daftar log.
    protected function ikon(): Attribute
    {
        return Attribute::get(fn() => match (true) {
            in_array($this->aksi, ['login', 'logout']) => 'lock',
            $this->aksi === 'terima' => 'check',
            $this->objek === 'folder' => 'folder',
            $this->objek === 'berkas' => 'file',
            $this->objek === 'akun' => 'user',
            default => 'clock',
        });
    }

    /** Catat satu aktivitas. Dilewati kalau tidak ada pengguna yang login. */
    public static function catat(string $aksi, string $objek, ?int $idObjek = null, ?string $keterangan = null): void
    {
        if (! auth()->id()) {
            return;
        }

        static::create([
            'id_pengguna' => auth()->id(),
            'aksi' => $aksi,
            'objek' => $objek,
            'id_objek' => $idObjek,
            'keterangan' => $keterangan,
            'keterangan' => $keterangan,
            'ip_address' => request()->ip(),
            'waktu' => now(),
            'waktu' => now(),
        ]);
    }
}
