<?php

namespace Database\Seeders;

use App\Models\Snack;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@snacks.com',
            'phone' => '254700000000',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create sample customer
        User::create([
            'name' => 'John Customer',
            'email' => 'customer@snacks.com',
            'phone' => '254711111111',
            'password' => Hash::make('password'),
            'role' => 'customer'
        ]);

        // Create snacks with stock and online image URLs
        $snacks = [
            [
                'name' => 'Mandazi', 
                'price' => 20.00, 
                'stock' => 50, 
                'photo' => 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=300&h=200&fit=crop'
            ],
            [
                'name' => 'Cakes', 
                'price' => 50.00, 
                'stock' => 30, 
                'photo' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=300&h=200&fit=crop'
            ],
            [
                'name' => 'Kahawa', 
                'price' => 30.00, 
                'stock' => 100, 
                'photo' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=300&h=200&fit=crop'
            ],
            [
                'name' => 'Smokie', 
                'price' => 40.00, 
                'stock' => 40, 
                'photo' => 'https://images.unsplash.com/photo-1551782450-17144efb9c50?w=300&h=200&fit=crop'
            ],
            [
                'name' => 'Nduma', 
                'price' => 80.00, 
                'stock' => 20, 
                'photo' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=300&h=200&fit=crop'
            ],
            [
                'name' => 'Eggs', 
                'price' => 25.00, 
                'stock' => 60, 
                'photo' => 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=300&h=200&fit=crop'
            ],
        ];

        foreach ($snacks as $snack) {
            Snack::create($snack);
        }
    }
}
