<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draf_berkas', function (Blueprint $table) {
            $table->id('id_draf');
            $table->foreignId('id_folder')->constrained('folder', 'id_folder')->cascadeOnDelete();
            $table->foreignId('id_lembaga')->constrained('lembaga', 'id_lembaga')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->string('nama_pengunggah', 100);
            $table->string('nama_file_asli', 255);
            $table->string('nama_file_server', 255);
            $table->string('jenis_file', 10);
            $table->integer('ukuran_file');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draf_berkas');
    }
};