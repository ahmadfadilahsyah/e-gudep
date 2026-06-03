<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MemberPosition;

class MemberPositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [

            ['nama_jabatan' => 'Pratama', 'kategori' => 'dewan_penggalang'],
            ['nama_jabatan' => 'Wakil Ketua', 'kategori' => 'dewan_penggalang'],
            ['nama_jabatan' => 'Kerani', 'kategori' => 'dewan_penggalang'],
            ['nama_jabatan' => 'Juru Uang', 'kategori' => 'dewan_penggalang'],
            ['nama_jabatan' => 'Anggota Dewan', 'kategori' => 'dewan_penggalang'],

            ['nama_jabatan' => 'Pinru', 'kategori' => 'regu'],
            ['nama_jabatan' => 'Wapinru', 'kategori' => 'regu'],
            ['nama_jabatan' => 'Anggota', 'kategori' => 'regu'],

            ['nama_jabatan' => 'Pembina Penggalang', 'kategori' => 'pembina'],
            ['nama_jabatan' => 'Pembantu Pembina', 'kategori' => 'pembina'],

            ['nama_jabatan' => 'Penguji', 'kategori' => 'penguji'],
        ];

        foreach ($positions as $position) {
            MemberPosition::firstOrCreate($position);
        }
    }
}