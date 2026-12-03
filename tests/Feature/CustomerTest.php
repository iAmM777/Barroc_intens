<?php

use App\Models\Contract;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\MaintenanceAppointment;
use App\Models\Order;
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
        ->get(route('customerList'));

    $response
        ->assertOk()
        ->assertSee('Oude bedrijfsnaam')
        ->assertSee('Oude Factuurstraat 1');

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
        ->assertRedirect(route('customerList'));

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
