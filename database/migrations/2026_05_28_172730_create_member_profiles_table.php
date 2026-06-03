<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('nta')->unique()->nullable();
            $table->string('nis')->unique()->nullable();

            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['laki_laki', 'perempuan'])->nullable();
            $table->text('alamat')->nullable();

            $table->string('kelas')->nullable();
            $table->string('regu')->nullable();
            $table->string('angkatan')->nullable();
            $table->date('tanggal_masuk')->nullable();

            $table->enum('tingkatan', [
                'penggalang_ramu',
                'penggalang_rakit',
                'penggalang_terap'
            ])->nullable();

            $table->string('jabatan')->nullable();
            $table->date('masa_bakti_mulai')->nullable();
            $table->date('masa_bakti_selesai')->nullable();

            $table->string('nama_wali')->nullable();
            $table->string('no_telp_wali')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
