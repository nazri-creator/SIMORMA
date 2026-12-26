<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proker', function (Blueprint $table) {
            $table->enum('jenis_proker', ['mingguan', 'bulanan', 'tahunan'])->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('proker', function (Blueprint $table) {
            $table->dropColumn('jenis_proker');
        });
    }
};
