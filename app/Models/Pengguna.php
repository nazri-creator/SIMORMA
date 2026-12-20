<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Pengguna extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    const DELETED_AT = 'dihapus_pada';

    protected $fillable = [
        'id_lembaga',
        'nama_pengguna',
        'email',
        'password_hash',
        'peran',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Beri tahu Laravel Auth kalau kolom password bernama password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }

    // Laravel kadang menyimpan ulang hash setelah login dan memakai nama kolom dari method ini.
    // Tanpa ini defaultnya 'password', kolom yang tidak ada di tabelmu.
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    // Untuk tampilan: $pengguna->inisial dan $pengguna->nama_lembaga
    protected function inisial(): Attribute
    {
        return Attribute::get(fn() => collect(explode(' ', $this->nama_pengguna))
            ->map(fn($kata) => mb_substr($kata, 0, 1))->take(2)->join(''));
    }

    protected function namaLembaga(): Attribute
    {
        return Attribute::get(fn() => $this->lembaga?->nama_lembaga ?? ucfirst($this->peran));
    }

    public function punyaPeran(string ...$peran): bool
    {
        return in_array($this->peran, $peran, true);
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga');
    }

    public function lembagaBinaan()
    {
        return $this->belongsToMany(Lembaga::class, 'pembina_lembaga', 'id_pengguna', 'id_lembaga')
            ->withTimestamps();
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna');
    }

    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'id_pengguna', 'id_pengguna');
    }
}
