<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'id_pengumuman';

    protected $fillable = ['id_pengirim', 'id_proker', 'id_folder', 'jenis_pengumuman', 'judul', 'isi',
        'tanggal_kirim', 'kirim_email'];

    protected function casts(): array
    {
        return ['tanggal_kirim' => 'datetime', 'kirim_email' => 'boolean'];
    }

    public function pengirim() { return $this->belongsTo(Pengguna::class, 'id_pengirim', 'id_pengguna')->withTrashed(); }
}