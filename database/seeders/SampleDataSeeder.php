<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            $this->command->error('No user found. Please run UserSeeder first.');
            return;
        }

        $store = $user->store;
        if (!$store) {
            $this->command->error('User has no store.');
            return;
        }

        $this->command->info("Seeding data for Store: {$store->name}");

        // 1. Create 30 random products
        $products = Product::factory()->count(30)->create([
            'store_id' => $store->id,
        ]);

        $this->command->info("Created 30 products.");

        // 2. Create 30 dummy orders
        Order::factory()->count(30)->create([
            'store_id' => $store->id,
        ])->each(function ($order) use ($products) {
            $itemCount = rand(1, 5);
            $totalAmount = 0;

            // Pick random products for this order
            $orderProducts = $products->random($itemCount);

            foreach ($orderProducts as $product) {
                $quantity = rand(1, 20);
                
                // Use the same pricing logic as OrderController
                $appliedPrice = ($quantity >= $product->bulk_threshold) 
                    ? $product->bulk_price 
                    : $product->unit_price;
                
                $lineTotal = $appliedPrice * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'applied_price' => $appliedPrice,
                    'line_total' => $lineTotal,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->created_at,
                ]);

                $totalAmount += $lineTotal;
            }

            $order->update(['total_amount' => $totalAmount]);
        });

        $this->command->info("Created 30 orders with random items.");
    }
}
