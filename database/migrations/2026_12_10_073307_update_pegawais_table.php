<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->renameColumn('nama_pegawai', 'nama');
            $table->renameColumn('jabatan', 'posisi');
            $table->decimal('gaji', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn('gaji');
            $table->renameColumn('nama', 'nama_pegawai');
            $table->renameColumn('posisi', 'jabatan');
        });
    }
};