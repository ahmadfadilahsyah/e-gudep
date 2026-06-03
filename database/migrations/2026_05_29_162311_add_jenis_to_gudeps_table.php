<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gudeps', function (Blueprint $table) {
            $table->enum('jenis', ['putra', 'putri'])->nullable()->after('nomor_gudep');
        });
    }

    public function down(): void
    {
        Schema::table('gudeps', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};