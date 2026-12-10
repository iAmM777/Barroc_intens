<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public const CATALOG = [
        [
            'article_number' => 'S234FREKT',
            'name' => 'Barroc Intens Italian Light',
            'category' => 'machine',
            'description' => 'Maandelijkse lease inclusief onderhoudscontract en automatische levering van 4 kg koffiebonen uit het leasecontract.',
            'price' => 499,
            'installation_cost' => 289,
            'has_grinder' => false,
            'grind_type' => 'nvt',
        ],
        [
            'article_number' => 'S234KNDPF',
            'name' => 'Barroc Intens Italian',
            'category' => 'machine',
            'description' => 'Maandelijkse lease inclusief onderhoudscontract en automatische levering van 4 kg koffiebonen uit het leasecontract.',
            'price' => 599,
            'installation_cost' => 289,
            'has_grinder' => false,
            'grind_type' => 'nvt',
        ],
        [
            'article_number' => 'S234NNBMV',
            'name' => 'Barroc Intens Italian Deluxe',
            'category' => 'machine',
            'description' => 'Maandelijkse lease inclusief onderhoudscontract, ingebouwde bonenmaler en automatische levering van 4 kg koffiebonen uit het leasecontract.',
            'price' => 799,
            'installation_cost' => 375,
            'has_grinder' => true,
            'grind_type' => 'nvt',
        ],
        [
            'article_number' => 'S234MMPLA',
            'name' => 'Barroc Intens Italian Deluxe Special',
            'category' => 'machine',
            'description' => 'Maandelijkse lease inclusief onderhoudscontract, ingebouwde bonenmaler en automatische levering van 4 kg koffiebonen uit het leasecontract.',
            'price' => 999,
            'installation_cost' => 375,
            'has_grinder' => true,
            'grind_type' => 'nvt',
        ],
        [
            'article_number' => 'S239KLIUP',
            'name' => 'Espresso Beneficio',
            'category' => 'koffiebonen',
            'description' => 'Zachte koffie uit Finca El Limoncillo, Nicaragua. Verkrijgbaar als hele bonen en automatisch gemalen espresso. Prijs per kg.',
            'price' => 21.60,
            'installation_cost' => 0,
            'has_grinder' => false,
            'grind_type' => 'bonen',
        ],
        [
            'article_number' => 'S239MNKLL',
            'name' => 'Yellow Bourbon Brasil',
            'category' => 'koffiebonen',
            'description' => 'Zeldzame gele Bourbon-koffie. Verkrijgbaar als hele bonen en automatisch gemalen espresso. Prijs per kg.',
            'price' => 23.20,
            'installation_cost' => 0,
            'has_grinder' => false,
            'grind_type' => 'bonen',
        ],
        [
            'article_number' => 'S239IPPSD',
            'name' => 'Espresso Roma',
            'category' => 'koffiebonen',
            'description' => 'Krachtige Italiaanse espresso. Verkrijgbaar als hele bonen en automatisch gemalen espresso. Prijs per kg.',
            'price' => 20.80,
            'installation_cost' => 0,
            'has_grinder' => false,
            'grind_type' => 'bonen',
        ],
        [
            'article_number' => 'S239EVVFS',
            'name' => 'Red Honey Honduras',
            'category' => 'koffiebonen',
            'description' => 'Koffie met honey-methode en zoete fruitsmaak. Verkrijgbaar als hele bonen en automatisch gemalen espresso. Prijs per kg.',
            'price' => 27.80,
            'installation_cost' => 0,
            'has_grinder' => false,
            'grind_type' => 'bonen',
        ],
    ];

    public const LEGACY_PRODUCT_NAMES = [
        'Barroc Espresso One',
        'Barroc Crema Pro',
        'Barroc Compact',
        'Barroc Office Plus',
        'Barroc Espresso Blend 1kg',
        'Barroc Crema Bonen 1kg',
        'Barroc Dark Roast 1kg',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = fake()->randomElement(self::CATALOG);

        return [
            'article_number' => fake()->unique()->bothify('BI-????-####'),
            'name' => $product['name'],
            'category' => $product['category'],
            'description' => $product['description'],
            'price' => $product['price'],
            'installation_cost' => $product['installation_cost'],
            'has_grinder' => $product['has_grinder'],
            'grind_type' => $product['grind_type'],
            'supplier' => fake()->company(),
            'stock_quantity' => fake()->numberBetween(0, 25),
            'min_stock_quantity' => 3,
        ];
    }

    public function machine(float $monthlyRate = 100, float $installationCost = 50): static
    {
        return $this->state(fn (): array => [
            ...$this->catalogProduct('machine'),
            'category' => 'machine',
            'price' => $monthlyRate,
            'installation_cost' => $installationCost,
        ]);
    }

    public function koffiebonen(float $pricePerKilogram = 20): static
    {
        return $this->state(fn (): array => [
            ...$this->catalogProduct('koffiebonen'),
            'category' => 'koffiebonen',
            'price' => $pricePerKilogram,
            'installation_cost' => 0,
        ]);
    }

    public function coffeeBeans(): static
    {
        return $this->state(fn (array $attributes): array => $this->catalogProduct('koffiebonen'));
    }

    /**
     * @return array<string, mixed>
     */
    private function catalogProduct(string $category): array
    {
        $products = array_values(array_filter(
            self::CATALOG,
            fn (array $product): bool => $product['category'] === $category,
        ));
        $product = fake()->randomElement($products);

        return [
            ...$product,
            'article_number' => fake()->unique()->bothify('BI-????-####'),
        ];
    }
}
