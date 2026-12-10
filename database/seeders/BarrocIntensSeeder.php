<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Department;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarrocIntensSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [];

        foreach (['Management', 'Finance', 'Sales', 'Inkoop', 'Maintenance'] as $name) {
            $departments[$name] = Department::firstOrCreate(['name' => $name]);
        }

        $users = [
            ['name' => 'Joris Pulles', 'email' => 'joris.pulles@example.test', 'department' => 'Management', 'is_manager' => true],
            ['name' => 'Maarten Pulles', 'email' => 'maarten.pulles@example.test', 'department' => 'Finance'],
            ['name' => 'John Vrees', 'email' => 'john.vrees@example.test', 'department' => 'Sales'],
            ['name' => 'Simon Nagelkerke', 'email' => 'simon.nagelkerke@example.test', 'department' => 'Inkoop'],
            ['name' => 'Jimmy Choi', 'email' => 'jimmy.choi@example.test', 'department' => 'Maintenance'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'department_id' => $departments[$user['department']]->id,
                    'name' => $user['name'],
                    'password' => 'password',
                    'is_manager' => $user['is_manager'] ?? false,
                    'is_active' => true,
                ],
            );
        }

        $customersToCreate = max(0, 50 - Customer::query()->count());

        if ($customersToCreate > 0) {
            Customer::factory()->count($customersToCreate)->create();
        }

        $products = [
            ['article_number' => 'MCH-LIGHT', 'name' => 'Barroc Light', 'category' => 'machine', 'price' => 89, 'installation_cost' => 75],
            ['article_number' => 'MCH-DELUXE', 'name' => 'Barroc Deluxe', 'category' => 'machine', 'price' => 189, 'installation_cost' => 150],
            ['article_number' => 'BEA-001', 'name' => 'Arabica Mild', 'category' => 'koffiebonen', 'price' => 16.5, 'installation_cost' => 0],
            ['article_number' => 'BEA-002', 'name' => 'Espresso Intens', 'category' => 'koffiebonen', 'price' => 18.75, 'installation_cost' => 0],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['article_number' => $product['article_number']], $product);
        }
    }
}
