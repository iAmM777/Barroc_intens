<?php

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Database\Seeders\BarrocIntensSeeder;
use Illuminate\Support\Facades\Hash;

it('seeds departments, internal users, customers, and the complete product catalog idempotently', function () {
    $this->seed(BarrocIntensSeeder::class);
    $this->seed(BarrocIntensSeeder::class);

    $joris = User::where('email', 'joris.pulles@example.test')->firstOrFail();

    $this->assertDatabaseCount('departments', 5);
    $this->assertDatabaseCount('users', 5);
    $this->assertDatabaseCount('customers', 50);
    $this->assertDatabaseCount('products', 8);
    expect(Product::query()->where('category', 'machine')->count())->toBe(4);
    expect(Product::query()->where('category', 'koffiebonen')->count())->toBe(4);
    $expectedProducts = [
        'S234FREKT' => [
            'name' => 'Barroc Intens Italian Light',
            'category' => 'machine',
            'price' => 499,
            'installation_cost' => 289,
            'has_grinder' => false,
        ],
        'S234KNDPF' => [
            'name' => 'Barroc Intens Italian',
            'category' => 'machine',
            'price' => 599,
            'installation_cost' => 289,
            'has_grinder' => false,
        ],
        'S234MMPLA' => [
            'name' => 'Barroc Intens Italian Deluxe Special',
            'category' => 'machine',
            'price' => 999,
            'installation_cost' => 375,
            'has_grinder' => true,
        ],
        'S234NNBMV' => [
            'name' => 'Barroc Intens Italian Deluxe',
            'category' => 'machine',
            'price' => 799,
            'installation_cost' => 375,
            'has_grinder' => true,
        ],
        'S239EVVFS' => [
            'name' => 'Red Honey Honduras',
            'category' => 'koffiebonen',
            'price' => 27.80,
            'installation_cost' => 0,
            'has_grinder' => false,
        ],
        'S239IPPSD' => [
            'name' => 'Espresso Roma',
            'category' => 'koffiebonen',
            'price' => 20.80,
            'installation_cost' => 0,
            'has_grinder' => false,
        ],
        'S239KLIUP' => [
            'name' => 'Espresso Beneficio',
            'category' => 'koffiebonen',
            'price' => 21.60,
            'installation_cost' => 0,
            'has_grinder' => false,
        ],
        'S239MNKLL' => [
            'name' => 'Yellow Bourbon Brasil',
            'category' => 'koffiebonen',
            'price' => 23.20,
            'installation_cost' => 0,
            'has_grinder' => false,
        ],
    ];

    expect(Product::query()->pluck('article_number')->sort()->values()->all())->toBe(array_keys($expectedProducts));

    foreach ($expectedProducts as $articleNumber => $attributes) {
        $this->assertDatabaseHas('products', [
            'article_number' => $articleNumber,
            ...$attributes,
        ]);
    }

    foreach (Product::query()->where('category', 'machine')->get() as $machine) {
        expect($machine->description)->toContain('onderhoudscontract')->toContain('4 kg');
    }

    foreach (Product::query()->where('category', 'koffiebonen')->get() as $coffeeBeans) {
        expect($coffeeBeans->description)->toContain('hele bonen')->toContain('automatisch gemalen espresso');
    }

    expect($joris->department->name)->toBe('Management');
    expect($joris->is_manager)->toBeTrue();
    expect(Hash::check('password', $joris->password))->toBeTrue();
});

it('updates legacy product records without breaking existing quote references', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = Customer::factory()->create();
    $legacyMachine = Product::factory()->machine()->create([
        'article_number' => 'BI-old-1234',
        'name' => 'Barroc Espresso One',
    ]);
    $quote = Quote::query()->create([
        'customer_id' => $customer->id,
        'created_by' => $salesUser->id,
        'payment_interval' => 'maandelijks',
        'status' => 'openstaand',
    ]);
    $quoteItem = $quote->items()->create([
        'product_id' => $legacyMachine->id,
        'quantity' => 1,
        'unit_price' => $legacyMachine->price,
        'installation_cost' => $legacyMachine->installation_cost,
    ]);

    $this->seed(BarrocIntensSeeder::class);

    $this->assertModelExists($legacyMachine);
    $this->assertDatabaseHas('products', [
        'id' => $legacyMachine->id,
        'article_number' => 'S234FREKT',
        'name' => 'Barroc Intens Italian Light',
    ]);
    $this->assertDatabaseHas('quote_items', [
        'id' => $quoteItem->id,
        'product_id' => $legacyMachine->id,
    ]);
    $this->assertDatabaseCount('products', 8);
});
