<?php

namespace Database\Seeders;

use App\Models\Hub;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gaminghub.com'],
            [
                'name' => 'Admin Gaming Hub',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'rifki123@gmail.com'],
            [
                'name' => 'Rifki',
                'password' => Hash::make('rifki123'),
                'role' => 'customer',
            ]
        );

        $defaultHubs = [
            [
                'hub_number' => 'HUB-01',
                'tier' => 'Standard',
                'facilities' => 'PS5, DualSense',
                'price_per_hour' => 15000,
                'status' => 'Tersedia',
            ],
            [
                'hub_number' => 'HUB-02',
                'tier' => 'Standard',
                'facilities' => 'PS5, DualSense',
                'price_per_hour' => 15000,
                'status' => 'Tersedia',
            ],
            [
                'hub_number' => 'VIP-01',
                'tier' => 'VIP',
                'facilities' => 'PS5, Nintendo Switch, Pro Controller',
                'price_per_hour' => 25000,
                'status' => 'Tersedia',
            ],
            [
                'hub_number' => 'VIP-02',
                'tier' => 'VIP',
                'facilities' => 'PS5, Nintendo Switch, Pro Controller',
                'price_per_hour' => 25000,
                'status' => 'Tersedia',
            ],
            [
                'hub_number' => 'VVIP-01',
                'tier' => 'VVIP',
                'facilities' => 'PS5, Nintendo, VR Gear, Netflix 4K',
                'price_per_hour' => 40000,
                'status' => 'Tersedia',
            ],
            [
                'hub_number' => 'VVIP-02',
                'tier' => 'VVIP',
                'facilities' => 'PS5, Nintendo, VR Gear, Netflix 4K',
                'price_per_hour' => 40000,
                'status' => 'Tersedia',
            ],
        ];

        foreach ($defaultHubs as $hub) {
            Hub::firstOrCreate(
                ['hub_number' => $hub['hub_number']],
                $hub
            );
        }
    }
}
