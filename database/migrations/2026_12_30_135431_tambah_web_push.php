<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_langganan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->text('endpoint');
            $table->char('endpoint_hash', 64)->unique();
            $table->string('public_key');
            $table->string('auth_token');
            $table->timestamps();
        });
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->timestamp('dikirim_push_pada')->nullable()->index();
        });
        // Notifikasi lama tidak ikut dikirim.
        DB::table('notifikasi')->update(['dikirim_push_pada' => now()]);
    }

    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropIndex(['dikirim_push_pada']);
            $table->dropColumn('dikirim_push_pada');
        });
        Schema::dropIfExists('push_langganan');
    }
};