<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scout_groups', function (Blueprint $table) {
            $table->foreignId('gudep_id')->after('id')->constrained()->cascadeOnDelete();
            $table->string('nama_regu')->after('gudep_id');
            $table->enum('jenis', ['putra', 'putri'])->nullable()->after('nama_regu');
        });
    }

    public function down(): void
    {
        Schema::table('scout_groups', function (Blueprint $table) {
            $table->dropForeign(['gudep_id']);
            $table->dropColumn(['gudep_id', 'nama_regu', 'jenis']);
        });
    }
};