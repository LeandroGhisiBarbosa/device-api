<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a demo user if not exists
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('password123')
            ]
        );

        // Create sample devices
        $devices = [
            [
                'name' => 'iPhone 15 Pro',
                'location' => 'Escritório Principal',
                'purchase_date' => '2023-09-15',
                'in_use' => true,
                'user_id' => $user->id
            ],
            [
                'name' => 'Samsung Galaxy S23',
                'location' => 'Filial Centro',
                'purchase_date' => '2023-02-10',
                'in_use' => false,
                'user_id' => $user->id
            ],
            [
                'name' => 'iPhone 14',
                'location' => 'Home Office',
                'purchase_date' => '2022-11-20',
                'in_use' => true,
                'user_id' => $user->id
            ],
            [
                'name' => 'Xiaomi Redmi Note 12',
                'location' => 'Laboratório',
                'purchase_date' => '2023-05-08',
                'in_use' => false,
                'user_id' => $user->id
            ],
            [
                'name' => 'Google Pixel 7',
                'location' => 'Estoque',
                'purchase_date' => '2023-01-15',
                'in_use' => false,
                'user_id' => $user->id
            ]
        ];

        foreach ($devices as $deviceData) {
            Device::create($deviceData);
        }
    }
}
