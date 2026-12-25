<?php

namespace App\Services;

use App\Models\Folder;
use App\Models\Lembaga;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NamaBerkas
{
    public static function bangun(Folder $folder, Lembaga $lembaga, string $ekstensi, int $urut = 1): string
    {
        $nama = implode('_', [
            Str::upper(Str::slug($folder->jenis_berkas)),
            Str::upper(Str::slug($lembaga->kode ?: $lembaga->nama_lembaga)),
            Str::slug($folder->periode),
        ]);

        if ($urut > 1) {
            $nama .= '_'.str_pad((string) $urut, 2, '0', STR_PAD_LEFT);
        }

        return $nama.'.'.$ekstensi;
    }

    public static function ekstensi(UploadedFile $file): string
    {
        $asal = strtolower($file->getClientOriginalExtension());

       return in_array($asal, ['pdf', 'docx', 'xlsx', 'pptx'], true) ? $asal : 'pdf';
    }

    public static function simpan(UploadedFile $file, Folder $folder, Lembaga $lembaga, int $urut): string
    {
        $ekstensi = self::ekstensi($file);
        $dir = "berkas/{$folder->id_folder}";

        do {
            $nama = self::bangun($folder, $lembaga, $ekstensi, $urut++);
        } while (Storage::exists("{$dir}/{$nama}"));

        return $file->storeAs($dir, $nama);
    }
        // Draf disimpan dengan nama acak; nama resmi dibuat saat dikirim.
    public static function simpanDraf(UploadedFile $file, Folder $folder): string
    {
        return $file->storeAs("berkas/{$folder->id_folder}/draf", Str::random(24).'.'.self::ekstensi($file));
    }
        // Memindahkan draf menjadi berkas resmi dengan nama otomatis.
    public static function pindahkan(string $dari, Folder $folder, Lembaga $lembaga, int $urut): string
    {
        $ekstensi = strtolower(pathinfo($dari, PATHINFO_EXTENSION));
        $dir = "berkas/{$folder->id_folder}";

        do {
            $nama = self::bangun($folder, $lembaga, $ekstensi, $urut++);
        } while (Storage::exists("{$dir}/{$nama}"));

        Storage::move($dari, "{$dir}/{$nama}");

        return "{$dir}/{$nama}";
    }
}