<?php

namespace App\Services;

class PenyimpananBerkas
{
    /** Satu-satunya tempat yang menentukan letak file di disk privat. */
    public static function lokasi(object $laporan): string
    {
        return "berkas/{$laporan->id_folder}/{$laporan->id_lembaga}/{$laporan->nama_file_server}";
    }

    public static function ukuranTeks(int|float $byte): string
    {
        foreach (['B', 'KB', 'MB', 'GB'] as $satuan) {
            if ($byte < 1024 || $satuan === 'GB') {
                return round($byte, 1).' '.$satuan;
            }
            $byte /= 1024;
        }
    }
}