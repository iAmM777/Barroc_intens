<?php

use App\Models\Customer;
use App\Models\Department;
use App\Models\User;

function customerAttributes(array $overrides = []): array
{
    return array_merge([
        'company_name' => 'Voorbeeld BV',
        'contact_name' => 'Robin de Vries',
        'email' => 'robin@example.test',
        'phone' => '0612345678',
        'billing_street' => 'Markt 1',
        'billing_postal_code' => '1234 AB',
        'billing_city' => 'Utrecht',
        'delivery_street' => 'Haven 2',
        'delivery_postal_code' => '2345 BC',
        'delivery_city' => 'Rotterdam',
        'payment_method' => 'factuur',
    ], $overrides);
}

it('redirects guests to sign in before showing the customer overview', function () {
    $response = $this->get(route('customers.index'));

    $response->assertRedirect(route('login'));
});

it('shows the new customer form to authenticated users', function () {
    $response = $this->actingAs(User::factory()->create())
        ->get(route('customers.create'));

    $response->assertOk()
        ->assertSeeText('Bedrijfsnaam')
        ->assertSeeText('Contactpersoon')
        ->assertSeeText('E-mailadres')
        ->assertSeeText('Factuuradres')
        ->assertSeeText('Afleveradres')
        ->assertSeeText('Betaalwijze');
});

it('searches and filters customers by their shared status', function () {
    Customer::create(customerAttributes(['company_name' => 'Oranje BV', 'status' => 'actief']));
    Customer::create(customerAttributes(['company_name' => 'Oranje Prospect', 'status' => 'prospect']));
    Customer::create(customerAttributes(['company_name' => 'Andere BV', 'status' => 'actief']));

    $response = $this->actingAs(User::factory()->create())
        ->get(route('customers.index', ['search' => 'Oranje', 'status' => 'actief']));

    $response->assertOk()
        ->assertSeeText('Oranje BV')
        ->assertDontSeeText('Oranje Prospect')
        ->assertDontSeeText('Andere BV');
});

it('shows centrally stored customers to other departments', function () {
    Customer::create(customerAttributes(['company_name' => 'Gedeelde klant BV']));
    $financeUser = User::factory()
        ->for(Department::factory()->create(['name' => 'Finance']))
        ->create();

    $response = $this->actingAs($financeUser)
        ->get(route('customers.index'));

    $response->assertOk()->assertSeeText('Gedeelde klant BV');
});

it('escapes customer data in the shared overview', function () {
    Customer::create(customerAttributes([
        'company_name' => '<script>alert(1)</script>',
    ]));

    $response = $this->actingAs(User::factory()->create())
        ->get(route('customers.index'));

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('creates a prospect from validated customer data', function () {
    $response = $this->actingAs(User::factory()->create())
        ->post(route('customers.store'), customerAttributes([
            'status' => 'actief',
            'bkr_status' => 'goedgekeurd',
        ]));

    $response->assertRedirect(route('customers.index'));
    $response->assertSessionHas('success', 'De klant/prospect is aangemaakt.');

    $this->assertDatabaseHas('customers', [
        'company_name' => 'Voorbeeld BV',
        'email' => 'robin@example.test',
        'payment_method' => 'factuur',
        'status' => 'prospect',
        'bkr_status' => 'niet_gecontroleerd',
    ]);
});

it('rejects customer creation when required fields are missing', function () {
    $response = $this->actingAs(User::factory()->create())
        ->post(route('customers.store'), []);

    $response->assertSessionHasErrors([
        'company_name',
        'contact_name',
        'email',
        'phone',
        'billing_street',
        'billing_postal_code',
        'billing_city',
        'delivery_street',
        'delivery_postal_code',
        'delivery_city',
        'payment_method',
    ]);
    expect(session('errors')->get('company_name'))
        ->toContain('Vul de bedrijfsnaam in.');
    $this->assertDatabaseCount('customers', 0);
});

it('rejects invalid email addresses and unsupported payment methods', function () {
    $response = $this->actingAs(User::factory()->create())
        ->post(route('customers.store'), customerAttributes([
            'email' => 'geen-email',
            'payment_method' => 'contant',
        ]));

    $response->assertSessionHasErrors(['email', 'payment_method']);
    expect(session('errors')->get('email'))
        ->toContain('Vul een geldig e-mailadres in.');
    expect(session('errors')->get('payment_method'))
        ->toContain('Kies een geldige betaalwijze.');
    $this->assertDatabaseCount('customers', 0);
});
