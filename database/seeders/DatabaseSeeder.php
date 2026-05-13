<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cleanswift.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '1234567890',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Staff User',
            'email' => 'staff@cleanswift.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '0987654321',
            'status' => 'active',
            'staff_approved_at' => now(),
        ]);

        User::create([
            'name' => 'Customer User',
            'email' => 'customer@cleanswift.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '1122334455',
            'status' => 'active',
        ]);

        $services = [
            ['name' => 'Wash & Fold', 'description' => 'Machine wash and fold service for your everyday clothes.', 'price' => 2.50, 'unit' => 'per_kg', 'category' => 'wash', 'estimated_days' => 1],
            ['name' => 'Wash & Iron', 'description' => 'Machine wash and professional ironing service.', 'price' => 4.00, 'unit' => 'per_kg', 'category' => 'wash', 'estimated_days' => 2],
            ['name' => 'Dry Cleaning', 'description' => 'Professional dry cleaning for delicate fabrics.', 'price' => 8.00, 'unit' => 'per_piece', 'category' => 'dry', 'estimated_days' => 3],
            ['name' => 'Ironing Only', 'description' => 'Professional steam ironing service only.', 'price' => 2.00, 'unit' => 'per_piece', 'category' => 'iron', 'estimated_days' => 1],
            ['name' => 'Fold Only', 'description' => 'Neat folding service for your clean laundry.', 'price' => 1.00, 'unit' => 'per_kg', 'category' => 'fold', 'estimated_days' => 1],
            ['name' => 'Comforters & Blankets', 'description' => 'Wash and dry for large comforters and blankets.', 'price' => 15.00, 'unit' => 'per_item', 'category' => 'wash', 'estimated_days' => 3],
            ['name' => 'Shoe Cleaning', 'description' => 'Professional shoe cleaning and deodorizing.', 'price' => 10.00, 'unit' => 'per_pair', 'category' => 'specialty', 'estimated_days' => 2],
            ['name' => 'Express Service', 'description' => 'Same-day express wash and fold service.', 'price' => 5.00, 'unit' => 'per_kg', 'category' => 'wash', 'estimated_days' => 1],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
