<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gudep;

class GudepSeeder extends Seeder
{
    public function run(): void
    {
        Gudep::updateOrCreate(
            ['nomor_gudep' => '31.080'],
            [
                'nama_gudep' => 'Gudep Putra',
                'jenis' => 'putra',
                'pangkalan' => 'SMP'
            ]
        );

        Gudep::updateOrCreate(
            ['nomor_gudep' => '31.081'],
            [
                'nama_gudep' => 'Gudep Putri',
                'jenis' => 'putri',
                'pangkalan' => 'SMP'
            ]
        );
    }
}