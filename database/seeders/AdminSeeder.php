<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@egudep.test'],
            [
                'name' => 'Admin E-Gudep',
                'password' => Hash::make('admin12345'),
                'status_keaktifan' => 'aktif',
            ]
        );

        $admin->assignRole('admin');
    }
}