<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user with a store
        $admin = User::updateOrCreate(
            ['phone' => '1234567890'],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
            ]
        );

        $adminStore = $admin->store()->firstOrCreate(['name' => 'Admin Store']);
        
        // Add some products to admin store
        if ($adminStore->products()->count() === 0) {
            $adminStore->products()->createMany([
                ['name' => 'Pizza', 'unit_price' => 10, 'bulk_price' => 8, 'bulk_threshold' => 5],
                ['name' => 'Burger', 'unit_price' => 5, 'bulk_price' => 4, 'bulk_threshold' => 10],
            ]);
        }

        // Create random users with stores and products
        User::factory(5)->create()->each(function ($user) {
            $store = $user->store()->create([
                'name' => $user->name . "'s Store"
            ]);

            // Add some random products to each store
            for ($i = 0; $i < 3; $i++) {
                $store->products()->create([
                    'name' => fake()->word(),
                    'unit_price' => fake()->randomFloat(2, 5, 50),
                    'bulk_price' => fake()->randomFloat(2, 4, 40),
                    'bulk_threshold' => fake()->numberBetween(5, 15),
                ]);
            }
        });
    }
}
