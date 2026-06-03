<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE member_profiles MODIFY tingkatan ENUM('penggalang', 'penggalang_ramu', 'penggalang_rakit', 'penggalang_terap') NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE member_profiles MODIFY tingkatan ENUM('penggalang_ramu', 'penggalang_rakit', 'penggalang_terap') NULL");
    }
};