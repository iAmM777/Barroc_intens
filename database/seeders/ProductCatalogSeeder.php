<?php

namespace Database\Seeders;

use App\Models\Product;
use Database\Factories\ProductFactory;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $legacyProducts = Product::query()
            ->whereIn('name', ProductFactory::LEGACY_PRODUCT_NAMES)
            ->orderBy('id')
            ->get()
            ->groupBy('category')
            ->map(fn ($products) => $products->values());

        foreach (ProductFactory::CATALOG as $attributes) {
            $product = Product::query()->firstOrNew([
                'article_number' => $attributes['article_number'],
            ]);

            if (! $product->exists) {
                $product = $legacyProducts->get($attributes['category'], collect())->shift() ?? $product;
            }

            $product->fill($attributes)->save();
        }
    }
}
