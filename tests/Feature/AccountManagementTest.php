<?php

use App\Models\Customer;
use App\Models\CustomerNote;
use App\Models\Department;
use App\Models\User;

beforeEach(function () {
    $this->manager = User::factory()->manager()->inDepartment('Management')->create();
});

it('forbids non-managers from account management', function () {
    $employee = User::factory()->inDepartment('Sales')->create();

    $this->actingAs($employee)->get(route('accounts.index'))->assertForbidden();
    $this->actingAs($employee)->post(route('accounts.store'), [])->assertForbidden();
    $this->actingAs($employee)->put(route('accounts.update', $employee), ['is_manager' => 1])->assertForbidden();
    $this->actingAs($employee)->delete(route('accounts.destroy', $this->manager))->assertForbidden();
});

it('lets managers list accounts', function () {
    $this->actingAs($this->manager)->get(route('accounts.index'))
        ->assertOk()
        ->assertSee($this->manager->email);
});

it('lets managers remove another manager while preserving historical references', function () {
    $otherManager = User::factory()
        ->manager()
        ->inDepartment('Management')
        ->create(['name' => 'Vertrekkende manager']);
    $customer = Customer::query()->create([
        'company_name' => 'Historische klant BV',
        'contact_name' => 'Contactpersoon',
        'email' => 'historisch@example.test',
        'phone' => '0612345678',
        'billing_street' => 'Markt 1',
        'billing_postal_code' => '1234 AB',
        'billing_city' => 'Utrecht',
        'delivery_street' => 'Haven 2',
        'delivery_postal_code' => '2345 BC',
        'delivery_city' => 'Rotterdam',
        'payment_method' => 'factuur',
    ]);
    CustomerNote::query()->create([
        'customer_id' => $customer->id,
        'user_id' => $otherManager->id,
        'note' => 'Notitie van vertrekkende manager.',
    ]);

    $response = $this->actingAs($this->manager)
        ->delete(route('accounts.destroy', $otherManager));

    $response->assertRedirect(route('accounts.index'))
        ->assertSessionHas('status', 'Account verwijderd. Historische gegevens blijven bewaard.');
    $this->assertSoftDeleted($otherManager);

    $this->get(route('accounts.index'))
        ->assertOk()
        ->assertDontSee($otherManager->email);
    $this->get(route('customers.show', $customer))
        ->assertOk()
        ->assertSeeText('Notitie van '.$otherManager->name);
});

it('does not let managers delete their own account', function () {
    $this->actingAs($this->manager)
        ->delete(route('accounts.destroy', $this->manager))
        ->assertForbidden();

    $this->assertNotSoftDeleted($this->manager);
});

it('lets managers see an overview of all departments with their employees', function () {
    $employee = User::factory()->inDepartment('Sales')->create(['name' => 'Verkoper Test']);
    Department::firstOrCreate(['name' => 'Finance']);

    $this->actingAs($this->manager)->get(route('departments.index'))
        ->assertOk()
        ->assertSeeInOrder(['Finance', 'Management', 'Sales'])
        ->assertSee($employee->name);
});

it('forbids non-managers from the department overview', function () {
    $employee = User::factory()->inDepartment('Sales')->create();

    $this->actingAs($employee)->get(route('departments.index'))->assertForbidden();
});

it('lets managers create an employee linked to a department', function () {
    $finance = Department::factory()->create(['name' => 'Finance']);

    $this->actingAs($this->manager)->post(route('accounts.store'), [
        'name' => 'Nieuwe Medewerker',
        'email' => 'nieuw@example.test',
        'password' => 'wachtwoord-123',
        'password_confirmation' => 'wachtwoord-123',
        'department_id' => $finance->id,
        'is_manager' => 0,
        'is_active' => 1,
    ])->assertRedirect(route('accounts.index'));

    $created = User::where('email', 'nieuw@example.test')->firstOrFail();
    expect($created->department_id)->toBe($finance->id);
    expect($created->is_manager)->toBeFalse();

    $this->post('/logout');
    $this->post('/login', ['email' => 'nieuw@example.test', 'password' => 'wachtwoord-123'])
        ->assertRedirect(route('finance.dashboard'));
});

it('validates new accounts', function () {
    $this->actingAs($this->manager)->post(route('accounts.store'), [
        'name' => '',
        'email' => $this->manager->email,
        'password' => 'short',
        'password_confirmation' => 'other',
        'department_id' => 999,
    ])->assertSessionHasErrors(['name', 'email', 'password', 'department_id', 'is_manager', 'is_active']);
});

it('lets managers change the department of an employee', function () {
    $employee = User::factory()->inDepartment('Sales')->create();
    $maintenance = Department::firstOrCreate(['name' => 'Maintenance']);

    $this->actingAs($this->manager)->put(route('accounts.update', $employee), [
        'name' => $employee->name,
        'email' => $employee->email,
        'department_id' => $maintenance->id,
        'is_manager' => 0,
        'is_active' => 1,
    ])->assertRedirect(route('accounts.index'));

    expect($employee->refresh()->department_id)->toBe($maintenance->id);
});

it('does not let managers demote or deactivate themselves', function () {
    $this->actingAs($this->manager)->put(route('accounts.update', $this->manager), [
        'name' => $this->manager->name,
        'email' => $this->manager->email,
        'department_id' => $this->manager->department_id,
        'is_manager' => 0,
        'is_active' => 0,
    ])->assertRedirect(route('accounts.index'));

    expect($this->manager->refresh()->is_manager)->toBeTrue();
    expect($this->manager->is_active)->toBeTrue();
});
