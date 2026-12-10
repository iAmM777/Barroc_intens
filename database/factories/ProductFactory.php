<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
            'article_number' => fake()->unique()->bothify('ART-#####'),
            'name' => fake()->words(2, true),
            'category' => 'machine',
            'description' => null,
            'price' => fake()->randomFloat(2, 20, 500),
            'installation_cost' => fake()->randomFloat(2, 0, 250),
            'grind_type' => 'nvt',
            'stock_quantity' => fake()->numberBetween(0, 20),
            'min_stock_quantity' => 3,
        ];
    }

    public function machine(float $monthlyRate = 100, float $installationCost = 50): static
    {
        return $this->state(fn (): array => [
            'category' => 'machine',
            'price' => $monthlyRate,
            'installation_cost' => $installationCost,
        ]);
    }

    public function koffiebonen(float $pricePerKilogram = 20): static
    {
        return $this->state(fn (): array => [
            'category' => 'koffiebonen',
            'price' => $pricePerKilogram,
            'installation_cost' => 0,
        ]);
    }
}
