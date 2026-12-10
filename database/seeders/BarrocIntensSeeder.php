<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Department;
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

        $this->call(ProductCatalogSeeder::class);
    }
}
