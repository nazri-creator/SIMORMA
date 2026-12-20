<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lembaga extends Model
{
    protected $table = 'lembaga';
    protected $primaryKey = 'id_lembaga';

    protected $fillable = [
        'nama_lembaga',
        'jenis_lembaga',
        'status_aktif',
        'kode'
    ];

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_lembaga', 'id_lembaga');
    }

    public function pembina()
    {
        return $this->belongsToMany(Pengguna::class, 'pembina_lembaga', 'id_lembaga', 'id_pengguna')
                    ->withTimestamps();
    }

    public function proker()
    {
        return $this->hasMany(Proker::class, 'id_lembaga', 'id_lembaga');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_lembaga', 'id_lembaga');
    }

    public function folderTujuan()
    {
        return $this->belongsToMany(Folder::class, 'folder_tujuan', 'id_lembaga', 'id_folder')
                    ->withTimestamps();
    }
}