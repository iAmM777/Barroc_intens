<?php

use App\Models\Product;
use App\Services\OffertePricingService;

function pricingService(array $overrides = []): OffertePricingService
{
    return new OffertePricingService([
        'beans_are_recurring' => true,
        'payment_intervals' => [
            'maandelijks' => ['label' => 'Maandelijks', 'months' => 1, 'discount_percentage' => 0],
            'driemaandelijks' => ['label' => 'Driemaandelijks', 'months' => 3, 'discount_percentage' => 10],
        ],
        ...$overrides,
    ]);
}

function pricingMachine(): Product
{
    return new Product(['name' => 'Pro 3', 'price' => 100, 'installation_cost' => 50]);
}

function pricingBeans(): Product
{
    return new Product(['name' => 'Arabica', 'price' => 20, 'installation_cost' => 0]);
}

test('it separates one-time and monthly amounts', function () {
    $result = pricingService()->calculate(pricingMachine(), 3, pricingBeans(), 5, 'maandelijks');

    expect($result['one_time_total'])->toBe(150.0)
        ->and($result['monthly_total'])->toBe(400.0)
        ->and($result['term_total'])->toBe(400.0)
        ->and(array_column($result['lines'], 'amount', 'key'))->toBe(['lease' => 300.0, 'installation' => 150.0, 'beans' => 100.0]);
});

test('the payment interval applies its discount to the lease and multiplies the term total', function () {
    $result = pricingService()->calculate(pricingMachine(), 2, pricingBeans(), 5, 'driemaandelijks');

    expect($result['monthly_total'])->toBe(280.0)
        ->and($result['term_total'])->toBe(840.0);
});

test('beans can be configured as a one-time cost', function () {
    $result = pricingService(['beans_are_recurring' => false])
        ->calculate(pricingMachine(), 1, pricingBeans(), 5, 'maandelijks');

    expect($result['one_time_total'])->toBe(150.0)
        ->and($result['monthly_total'])->toBe(100.0);
});

test('an unknown payment interval is rejected', function () {
    pricingService()->calculate(pricingMachine(), 1, pricingBeans(), 1, 'jaarlijks');
})->throws(InvalidArgumentException::class);
