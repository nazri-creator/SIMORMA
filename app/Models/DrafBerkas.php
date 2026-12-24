<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrafBerkas extends Model
{
    protected $table = 'draf_berkas';
    protected $primaryKey = 'id_draf';

    protected $fillable = ['id_folder', 'id_lembaga', 'id_pengguna', 'nama_pengunggah',
        'nama_file_asli', 'nama_file_server', 'jenis_file', 'ukuran_file'];

    public function folder() { return $this->belongsTo(Folder::class, 'id_folder', 'id_folder'); }
    public function lembaga() { return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga'); }
}