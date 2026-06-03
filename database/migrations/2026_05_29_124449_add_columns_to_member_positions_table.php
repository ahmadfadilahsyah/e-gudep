<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_positions', function (Blueprint $table) {
            $table->string('nama_jabatan')->after('id');
            $table->enum('kategori', [
                'gudep',
                'dewan_penggalang',
                'regu',
                'pembina',
                'penguji'
            ])->after('nama_jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('member_positions', function (Blueprint $table) {
            $table->dropColumn(['nama_jabatan', 'kategori']);
        });
    }
};