<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Laporan extends Model
{
    use SoftDeletes;

    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    const DELETED_AT = 'dihapus_pada';

    protected $fillable = ['id_folder', 'id_lembaga', 'id_pengguna', 'id_verifikator', 'nama_pengunggah',
        'nama_file_asli', 'nama_file_server', 'jenis_file', 'ukuran_file', 'status_unggah',
        'status_verifikasi', 'catatan_verifikasi', 'tanggal_verifikasi', 'tanggal_unggah_pertama'];

    protected function casts(): array
    {
        return ['tanggal_verifikasi' => 'datetime', 'tanggal_unggah_pertama' => 'datetime'];
    }

    public function folder()      { return $this->belongsTo(Folder::class, 'id_folder', 'id_folder'); }
    public function lembaga()     { return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga'); }
    public function pengunggah()  { return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna')->withTrashed(); }
    public function verifikator() { return $this->belongsTo(Pengguna::class, 'id_verifikator', 'id_pengguna')->withTrashed(); }
    public function catatan()     { return $this->hasMany(Catatan::class, 'id_laporan', 'id_laporan'); }
}