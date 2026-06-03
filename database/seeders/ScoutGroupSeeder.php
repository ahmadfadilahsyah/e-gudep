<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gudep;
use App\Models\ScoutGroup;

class ScoutGroupSeeder extends Seeder
{
    public function run(): void
    {
        $gudep = Gudep::first();

        if (!$gudep) {
            return;
        }

        $groups = [
            ['nama_regu' => 'Elang', 'jenis' => 'putra'],
            ['nama_regu' => 'Rajawali', 'jenis' => 'putra'],
            ['nama_regu' => 'Mawar', 'jenis' => 'putri'],
            ['nama_regu' => 'Melati', 'jenis' => 'putri'],
        ];

        foreach ($groups as $group) {
            ScoutGroup::firstOrCreate(
                [
                    'gudep_id' => $gudep->id,
                    'nama_regu' => $group['nama_regu'],
                ],
                [
                    'jenis' => $group['jenis'],
                ]
            );
        }
    }
}