<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gudeps', function (Blueprint $table) {
            $table->string('nama_gudep')->after('id');
            $table->string('nomor_gudep')->nullable()->after('nama_gudep');
            $table->string('pangkalan')->nullable()->after('nomor_gudep');
            $table->text('alamat')->nullable()->after('pangkalan');
            $table->string('kamabigus')->nullable()->after('alamat');
            $table->string('ka_gudep')->nullable()->after('kamabigus');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('ka_gudep');
        });
    }

    public function down(): void
    {
        Schema::table('gudeps', function (Blueprint $table) {
            $table->dropColumn([
                'nama_gudep',
                'nomor_gudep',
                'pangkalan',
                'alamat',
                'kamabigus',
                'ka_gudep',
                'status',
            ]);
        });
    }
};