<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Room;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@boardinghouse.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);

        // Create sample tenants
        $tenants = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ];

        foreach ($tenants as $tenant) {
            User::create([
                'name' => $tenant['name'],
                'email' => $tenant['email'],
                'password' => Hash::make('password'),
                'user_type' => 'tenant',
            ]);
        }

        // Create sample rooms
        $rooms = [
            ['room_number' => '101', 'monthly_rental_fee' => 5000, 'capacity' => 2],
            ['room_number' => '102', 'monthly_rental_fee' => 5500, 'capacity' => 2],
            ['room_number' => '103', 'monthly_rental_fee' => 6000, 'capacity' => 3],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}