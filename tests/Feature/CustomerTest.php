<?php

use App\Models\Contract;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Invoice;
use App\Models\MaintenanceAppointment;
use App\Models\MaintenanceTicket;
use App\Models\Order;
use App\Models\Quote;
use App\Models\User;
use App\Models\WorkOrder;

function createCustomer(): Customer
{
    return Customer::create([
        'company_name' => 'Oude bedrijfsnaam',
        'contact_name' => 'Voorbeeld Contact',
        'email' => 'contact@example.test',
        'phone' => '0612345678',
        'kvk_number' => '12345678',
        'vat_number' => 'NL123456789B01',
        'billing_street' => 'Oude Factuurstraat 1',
        'billing_postal_code' => '1234 AB',
        'billing_city' => 'Utrecht',
        'delivery_street' => 'Oude Bezorgstraat 2',
        'delivery_postal_code' => '2345 BC',
        'delivery_city' => 'Utrecht',
        'payment_method' => 'factuur',
        'status' => 'actief',
        'bkr_status' => 'negatief',
    ]);
}

function customerUpdateData(): array
{
    return [
        'company_name' => 'Nieuwe bedrijfsnaam',
        'contact_name' => 'Nieuwe Contactpersoon',
        'email' => 'nieuw@example.test',
        'phone' => '0698765432',
        'kvk_number' => '87654321',
        'vat_number' => 'NL987654321B01',
        'billing_street' => 'Nieuwe Factuurstraat 10',
        'billing_postal_code' => '3456 CD',
        'billing_city' => 'Rotterdam',
        'delivery_street' => 'Nieuwe Bezorgstraat 20',
        'delivery_postal_code' => '4567 DE',
        'delivery_city' => 'Rotterdam',
        'payment_method' => 'automatische_incasso',
        'status' => 'actief',
    ];
}

test('authenticated users can access the customer list and edit form', function () {
    $customer = createCustomer();
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('customers.index'));

    $response
        ->assertOk()
        ->assertSee('Oude bedrijfsnaam')
        ->assertSee('Oude Factuurstraat 1')
        ->assertSee(route('customers.show', $customer), false)
        ->assertSee(route('customers.edit', $customer), false);

    $response = $this
        ->get(route('customers.edit', $customer));

    $response
        ->assertOk()
        ->assertSee('name="billing_street"', false)
        ->assertSee('value="Oude Factuurstraat 1"', false);
});

test('customer updates are visible through order invoice and maintenance relations', function () {
    $customer = createCustomer();
    $contract = Contract::create([
        'contract_number' => 'CONTRACT-100',
        'customer_id' => $customer->id,
        'start_date' => '2026-01-01',
    ]);
    $order = Order::create([
        'order_number' => 'ORDER-100',
        'contract_id' => $contract->id,
        'customer_id' => $customer->id,
    ]);
    $invoice = Invoice::create([
        'invoice_number' => 'INVOICE-100',
        'customer_id' => $customer->id,
        'contract_id' => $contract->id,
        'order_id' => $order->id,
        'amount_excl_vat' => 100,
        'vat_percentage' => 21,
        'total_amount' => 121,
    ]);
    $maintenanceUser = User::factory()->create();
    $appointment = MaintenanceAppointment::create([
        'customer_id' => $customer->id,
        'technician_id' => $maintenanceUser->id,
        'planner_id' => $maintenanceUser->id,
        'appointment_type' => 'storing',
        'start_time' => '2026-01-02 09:00:00',
        'end_time' => '2026-01-02 10:00:00',
    ]);
    $workOrder = WorkOrder::create([
        'appointment_id' => $appointment->id,
        'technician_id' => $maintenanceUser->id,
        'work_performed' => 'Klantbezoek',
        'completed_at' => '2026-01-02 10:00:00',
    ]);
    $data = customerUpdateData();
    $data['bkr_status'] = 'goedgekeurd';
    $data['bkr_checked_by'] = User::factory()->create()->id;

    $response = $this
        ->actingAs(User::factory()->create())
        ->put(route('customers.update', $customer), $data);

    $response
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'Klantgegevens zijn bijgewerkt.')
        ->assertRedirect(route('customers.index'));

    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'billing_street' => 'Nieuwe Factuurstraat 10',
        'delivery_city' => 'Rotterdam',
        'email' => 'nieuw@example.test',
    ]);
    expect($customer->fresh()->bkr_status)->toBe('negatief');
    expect($invoice->fresh()->customer->billing_street)->toBe('Nieuwe Factuurstraat 10');
    expect($order->fresh()->customer->delivery_city)->toBe('Rotterdam');
    expect($appointment->fresh()->customer->email)->toBe('nieuw@example.test');
    expect($workOrder->fresh()->appointment->customer->company_name)->toBe('Nieuwe bedrijfsnaam');
});

test('invalid customer data is rejected without changing the existing record', function () {
    $customer = createCustomer();

    $response = $this
        ->actingAs(User::factory()->create())
        ->from(route('customers.edit', $customer))
        ->put(route('customers.update', $customer), []);

    $response
        ->assertSessionHasErrors(['company_name', 'email', 'billing_street'])
        ->assertRedirect(route('customers.edit', $customer));

    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'company_name' => 'Oude bedrijfsnaam',
        'billing_street' => 'Oude Factuurstraat 1',
    ]);
});

test('unauthenticated users cannot update customer details', function () {
    $customer = createCustomer();

    $response = $this->put(route('customers.update', $customer), customerUpdateData());

    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'billing_street' => 'Oude Factuurstraat 1',
    ]);
});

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

test('redirects guests to sign in before showing the customer overview', function () {
    $response = $this->get(route('customers.index'));

    $response->assertRedirect(route('login'));
});

test('shows the new customer form to authenticated users', function () {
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

test('searches and filters customers by their shared status', function () {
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

test('shows centrally stored customers to other departments', function () {
    Customer::create(customerAttributes(['company_name' => 'Gedeelde klant BV']));
    $financeUser = User::factory()
        ->for(Department::factory()->create(['name' => 'Finance']))
        ->create();

    $response = $this->actingAs($financeUser)
        ->get(route('customers.index'));

    $response->assertOk()->assertSeeText('Gedeelde klant BV');
});

test('escapes customer data in the shared overview', function () {
    Customer::create(customerAttributes([
        'company_name' => '<script>alert(1)</script>',
    ]));

    $response = $this->actingAs(User::factory()->create())
        ->get(route('customers.index'));

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('creates a prospect from validated customer data', function () {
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

test('rejects customer creation when required fields are missing', function () {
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

test('rejects invalid email addresses and unsupported payment methods', function () {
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

test('shows customer notes and commercial and maintenance history on the timeline', function () {
    $customer = createCustomer();
    $author = User::factory()->create();
    $quote = Quote::create([
        'customer_id' => $customer->id,
        'created_by' => $author->id,
        'intake_notes' => 'Wenst een nieuwe koffiemachine.',
        'status' => 'verzonden',
        'sent_at' => '2026-11-20 10:00:00',
    ]);
    $contract = Contract::create([
        'contract_number' => 'CONTRACT-TIMELINE-1',
        'customer_id' => $customer->id,
        'quote_id' => $quote->id,
        'start_date' => '2026-12-01',
        'status' => 'ondertekend',
        'signed_at' => '2026-11-22 12:00:00',
    ]);
    $order = Order::create([
        'order_number' => 'ORDER-TIMELINE-1',
        'contract_id' => $contract->id,
        'customer_id' => $customer->id,
        'status' => 'in_behandeling',
    ]);
    $ticket = MaintenanceTicket::create([
        'customer_id' => $customer->id,
        'reported_by' => $author->id,
        'error_code' => 'E-42',
        'description' => 'De machine warmt niet op.',
        'status' => 'ingepland',
    ]);
    MaintenanceAppointment::create([
        'customer_id' => $customer->id,
        'ticket_id' => $ticket->id,
        'technician_id' => $author->id,
        'planner_id' => $author->id,
        'appointment_type' => 'storing',
        'start_time' => '2026-11-25 09:00:00',
        'end_time' => '2026-11-25 10:00:00',
        'status' => 'afgerond',
    ]);
    $customer->notes()->create([
        'user_id' => $author->id,
        'note' => 'Besproken: installatie op een rustig moment.',
        'appointment_date' => '2026-12-10 14:30:00',
    ]);

    $response = $this->actingAs($author)
        ->get(route('customers.show', $customer));

    $response->assertOk()
        ->assertSeeText('Tijdlijn')
        ->assertSeeText('Afspraken')
        ->assertSeeText('Offertes')
        ->assertSeeText('Contracten')
        ->assertSeeText('Bestellingen')
        ->assertSeeText('Storingen')
        ->assertSeeText('Besproken: installatie op een rustig moment.')
        ->assertSeeText('Storingsafspraak')
        ->assertSeeText('Wenst een nieuwe koffiemachine.')
        ->assertSeeText('CONTRACT-TIMELINE-1')
        ->assertSeeText('ORDER-TIMELINE-1')
        ->assertSeeText('De machine warmt niet op.')
        ->assertSeeText('Gesprek vastleggen');

    $quotesTab = $this->get(route('customers.show', ['customer' => $customer, 'tab' => 'quotes']));

    $quotesTab->assertOk()
        ->assertSeeText('Wenst een nieuwe koffiemachine.')
        ->assertDontSeeText('Besproken: installatie op een rustig moment.')
        ->assertDontSeeText('De machine warmt niet op.');
});

test('saves customer conversation notes with the signed-in author and escapes the note', function () {
    $customer = createCustomer();
    $author = User::factory()->create();
    $note = 'Wens besproken: <script>alert("xss")</script>';

    $response = $this->actingAs($author)
        ->post(route('customers.notes.store', $customer), [
            'note' => $note,
            'appointment_date' => '2026-12-10T14:30',
        ]);

    $response->assertRedirect(route('customers.show', ['customer' => $customer, 'tab' => 'notes']))
        ->assertSessionHas('status', 'Gespreksnotitie toegevoegd.');
    $this->assertDatabaseHas('customer_notes', [
        'customer_id' => $customer->id,
        'user_id' => $author->id,
        'note' => $note,
        'appointment_date' => '2026-12-10 14:30:00',
    ]);

    $details = $this->get(route('customers.show', ['customer' => $customer, 'tab' => 'notes']));

    $details->assertOk()
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertSeeText('Notitie van '.$author->name);
});

test('rejects empty customer conversation notes without saving them', function () {
    $customer = createCustomer();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('customers.show', ['customer' => $customer, 'tab' => 'notes']))
        ->post(route('customers.notes.store', $customer), [
            'note' => '',
            'appointment_date' => 'not-a-date',
        ]);

    $response->assertSessionHasErrors(['note', 'appointment_date'])
        ->assertRedirect(route('customers.show', ['customer' => $customer, 'tab' => 'notes']));
    expect(session('errors')->get('note'))->toContain('Vul een gespreksnotitie in.');
    $this->assertDatabaseCount('customer_notes', 0);
});

test('guests cannot add customer conversation notes', function () {
    $customer = createCustomer();

    $response = $this->post(route('customers.notes.store', $customer), [
        'note' => 'Afspraak gemaakt.',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseCount('customer_notes', 0);
});
