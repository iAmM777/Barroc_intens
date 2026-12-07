<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'contact_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'kvk_number' => fake()->optional()->numerify('########'),
            'vat_number' => fake()->optional()->bothify('NL#########B##'),
            'billing_street' => fake()->streetAddress(),
            'billing_postal_code' => fake()->postcode(),
            'billing_city' => fake()->city(),
            'delivery_street' => fake()->streetAddress(),
            'delivery_postal_code' => fake()->postcode(),
            'delivery_city' => fake()->city(),
            'payment_method' => fake()->randomElement(['factuur', 'automatische_incasso']),
            'status' => fake()->randomElement(['prospect', 'actief', 'opgezegd']),
        ];
    }
}
