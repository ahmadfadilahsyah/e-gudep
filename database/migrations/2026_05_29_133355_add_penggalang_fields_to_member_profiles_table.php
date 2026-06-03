<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->string('jabatan_regu')->nullable()->after('regu');
            $table->string('jabatan_dewan')->nullable()->after('jabatan_regu');
            $table->boolean('is_penguji')->default(false)->after('jabatan_dewan');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'jabatan_regu',
                'jabatan_dewan',
                'is_penguji',
            ]);
        });
    }
};