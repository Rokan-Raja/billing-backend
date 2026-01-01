<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $unitPrice = $this->faker->randomFloat(2, 5, 50);
        return [
            'name' => $this->faker->words(2, true),
            'unit_price' => $unitPrice,
            'bulk_price' => $unitPrice * 0.8,
            'bulk_threshold' => $this->faker->numberBetween(10, 50),
        ];
    }
}
