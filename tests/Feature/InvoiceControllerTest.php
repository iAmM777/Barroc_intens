<?php

use App\Models\Contract;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Notifications\PaymentReminder;
use Illuminate\Support\Facades\Notification;

function createInvoiceFixture(string $status = 'onbetaald'): array
{
    $customer = Customer::factory()->create();
    $contract = Contract::create([
        'contract_number' => 'CONTRACT-INVOICE-'.fake()->unique()->numerify('###'),
        'customer_id' => $customer->id,
        'start_date' => '2026-01-01',
    ]);
    $order = Order::create([
        'order_number' => 'ORDER-INVOICE-'.fake()->unique()->numerify('###'),
        'contract_id' => $contract->id,
        'customer_id' => $customer->id,
        'status' => 'wacht_op_betaling',
    ]);
    $invoice = Invoice::create([
        'invoice_number' => 'INVOICE-'.fake()->unique()->numerify('###'),
        'customer_id' => $customer->id,
        'contract_id' => $contract->id,
        'order_id' => $order->id,
        'amount_excl_vat' => 100,
        'vat_percentage' => 21,
        'total_amount' => 121,
        'status' => $status,
    ]);

    return [$customer, $contract, $order, $invoice];
}

it('forbids invoice management for another department', function () {
    $user = User::factory()->inDepartment('Sales')->create();

    $this->actingAs($user)
        ->get(route('finance.invoices.index'))
        ->assertForbidden();
});

it('filters the invoice table by payment status', function () {
    [$customer, $contract, $order, $paidInvoice] = createInvoiceFixture('betaald');
    [, , , $unpaidInvoice] = createInvoiceFixture('onbetaald');
    $user = User::factory()->inDepartment('Finance')->create();

    $this->actingAs($user)
        ->get(route('finance.invoices.index', ['status' => 'betaald']))
        ->assertOk()
        ->assertSee($paidInvoice->invoice_number)
        ->assertDontSee($unpaidInvoice->invoice_number);
});

it('marks an invoice paid and releases its order', function () {
    [, , $order, $invoice] = createInvoiceFixture('onbetaald');
    $user = User::factory()->inDepartment('Finance')->create();

    $this->actingAs($user)
        ->post(route('finance.invoices.paid', $invoice))
        ->assertRedirect();

    $invoice->refresh();
    $order->refresh();

    expect($invoice->status)->toBe('betaald');
    expect($invoice->paid_marked_by)->toBe($user->id);
    expect($invoice->paid_at)->not->toBeNull();
    expect($order->status)->toBe('vrijgegeven');
});

it('sends a payment reminder and records it for an overdue invoice', function () {
    $this->travelTo('2026-12-08 10:00:00');
    Notification::fake();
    [$customer, , , $invoice] = createInvoiceFixture('achterstallig');
    $user = User::factory()->inDepartment('Finance')->create();

    $this->actingAs($user)
        ->post(route('finance.invoices.reminder', $invoice))
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertSentOnDemand(PaymentReminder::class, function (PaymentReminder $notification, array $channels) use ($invoice) {
        return $notification->invoice->is($invoice) && $channels === ['mail'];
    });

    $invoice->refresh();

    expect($invoice->status)->toBe('achterstallig');
    expect($invoice->last_reminder_sent_at->equalTo(now()))->toBeTrue();
});
