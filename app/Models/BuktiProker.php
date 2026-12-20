<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiProker extends Model
{
    protected $table = 'bukti_proker';
    protected $primaryKey = 'id_bukti';

    protected $fillable = ['id_proker', 'id_verifikator', 'jenis_bukti', 'wajib', 'nama_file_asli',
        'nama_file_server', 'waktu_unggah', 'status_verifikasi', 'catatan_verifikasi', 'tanggal_verifikasi'];

    protected function casts(): array
    {
        return ['wajib' => 'boolean', 'waktu_unggah' => 'datetime', 'tanggal_verifikasi' => 'datetime'];
    }

    public function proker()      { return $this->belongsTo(Proker::class, 'id_proker', 'id_proker'); }
    public function verifikator() { return $this->belongsTo(Pengguna::class, 'id_verifikator', 'id_pengguna')->withTrashed(); }
}