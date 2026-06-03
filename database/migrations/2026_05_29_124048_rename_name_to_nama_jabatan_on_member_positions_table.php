<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('member_positions', 'name') && !Schema::hasColumn('member_positions', 'nama_jabatan')) {
            DB::statement("ALTER TABLE member_positions CHANGE name nama_jabatan VARCHAR(255) NOT NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('member_positions', 'nama_jabatan') && !Schema::hasColumn('member_positions', 'name')) {
            DB::statement("ALTER TABLE member_positions CHANGE nama_jabatan name VARCHAR(255) NOT NULL");
        }
    }
};