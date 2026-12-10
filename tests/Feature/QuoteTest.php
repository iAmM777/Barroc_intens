<?php

use App\Mail\QuoteMail;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;

function salesUser(): User
{
    return User::factory()->inDepartment('Sales')->create();
}

function offerteProducts(): array
{
    return [
        'machine' => Product::factory()->machine(100, 50)->create(['name' => 'Pro 3']),
        'beans' => Product::factory()->koffiebonen(20)->create(['name' => 'Arabica']),
    ];
}

function offertePayload(array $products, Customer $customer, array $overrides = []): array
{
    return [
        'customer_id' => $customer->id,
        'machine_product_id' => $products['machine']->id,
        'machine_quantity' => 3,
        'beans_product_id' => $products['beans']->id,
        'beans_kilograms' => 5,
        'grind_type' => 'espresso',
        'payment_interval' => 'maandelijks',
        'intake_notes' => 'Wil graag een proefperiode.',
        'status' => 'openstaand',
        ...$overrides,
    ];
}

test('only sales and managers can use the offerte screens', function () {
    $this->get(route('quotes.create'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->inDepartment('Finance')->create())
        ->get(route('quotes.create'))
        ->assertForbidden();

    $this->actingAs(User::factory()->manager()->inDepartment('Management')->create())
        ->get(route('quotes.index'))
        ->assertOk();
});

test('the intake form lists customers, machines and beans', function () {
    $products = offerteProducts();
    $customer = Customer::factory()->create(['company_name' => 'Koffie BV']);

    $this->actingAs(salesUser())
        ->get(route('quotes.create', ['customer' => $customer->id]))
        ->assertOk()
        ->assertSee('Koffie BV')
        ->assertSee($products['machine']->name)
        ->assertSee($products['beans']->name)
        ->assertSee('name="machine_quantity"', false);
});

test('the live preview returns the server-side calculation', function () {
    $products = offerteProducts();

    $this->actingAs(salesUser())
        ->postJson(route('quotes.preview'), Arr::except(offertePayload($products, Customer::factory()->create()), ['customer_id', 'status', 'intake_notes']))
        ->assertOk()
        ->assertJsonPath('one_time_total', 250)
        ->assertJsonPath('monthly_total', 300);
});

test('an openstaand offerte is stored with a price snapshot and no e-mail is sent', function () {
    Mail::fake();
    $products = offerteProducts();
    $customer = Customer::factory()->create();
    $user = salesUser();

    $response = $this->actingAs($user)->post(route('quotes.store'), offertePayload($products, $customer, [
        'one_time_total' => 1,
        'monthly_total' => 1,
    ]));

    $quote = Quote::sole();
    $response->assertRedirect(route('quotes.show', $quote));
    expect($quote)
        ->customer_id->toBe($customer->id)
        ->created_by->toBe($user->id)
        ->status->toBe('openstaand')
        ->sent_at->toBeNull()
        ->grind_type->toBe('espresso')
        ->one_time_total->toBe('250.00')
        ->monthly_total->toBe('300.00');
    expect($quote->items)->toHaveCount(2);
    $this->assertDatabaseHas('quote_items', ['quote_id' => $quote->id, 'product_id' => $products['machine']->id, 'quantity' => 3, 'unit_price' => 100, 'installation_cost' => 50]);
    $this->assertDatabaseHas('quote_items', ['quote_id' => $quote->id, 'product_id' => $products['beans']->id, 'quantity' => 5, 'unit_price' => 20]);
    Mail::assertNothingSent();
});

test('a verzonden offerte is mailed to the customer and marked as sent', function () {
    Mail::fake();
    $customer = Customer::factory()->create(['email' => 'klant@example.test']);

    $this->actingAs(salesUser())
        ->post(route('quotes.store'), offertePayload(offerteProducts(), $customer, ['status' => 'verzonden']))
        ->assertSessionHas('status');

    $quote = Quote::sole();
    expect($quote->status)->toBe('verzonden')->and($quote->sent_at)->not->toBeNull();
    Mail::assertSent(QuoteMail::class, fn (QuoteMail $mail): bool => $mail->hasTo('klant@example.test') && $mail->quote->is($quote));
});

test('the offerte mail shows the calculation', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(salesUser())->post(route('quotes.store'), offertePayload(offerteProducts(), $customer));

    $mail = new QuoteMail(Quote::sole());

    $mail->assertSeeInText('Lease Pro 3')
        ->assertSeeInText('€ 300,00')
        ->assertSeeInText('€ 250,00')
        ->assertSeeInText('Espresso');
});

test('the offerte stays openstaand when the e-mail cannot be sent', function () {
    Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('Mailserver onbereikbaar'));
    $customer = Customer::factory()->create();

    $this->actingAs(salesUser())
        ->post(route('quotes.store'), offertePayload(offerteProducts(), $customer, ['status' => 'verzonden']))
        ->assertSessionHas('error');

    expect(Quote::sole())->status->toBe('openstaand')->sent_at->toBeNull();
});

test('an openstaand offerte can be sent later but not twice', function () {
    Mail::fake();
    $this->actingAs(salesUser())->post(route('quotes.store'), offertePayload(offerteProducts(), Customer::factory()->create()));
    $quote = Quote::sole();

    $this->post(route('quotes.send', $quote))->assertSessionHas('status');
    $this->post(route('quotes.send', $quote))->assertSessionHas('error');

    expect($quote->fresh()->status)->toBe('verzonden');
    Mail::assertSent(QuoteMail::class, 1);
});

test('required intake fields are validated and nothing is saved', function () {
    Mail::fake();

    $this->actingAs(salesUser())
        ->post(route('quotes.store'), ['machine_quantity' => 0, 'beans_kilograms' => 0, 'status' => 'ondertekend'])
        ->assertSessionHasErrors(['customer_id', 'machine_product_id', 'machine_quantity', 'beans_product_id', 'beans_kilograms', 'grind_type', 'payment_interval', 'status']);

    $this->assertDatabaseCount('quotes', 0);
});

test('products of the wrong category and customers without a valid e-mail are rejected', function () {
    $products = offerteProducts();
    $customer = Customer::factory()->create(['email' => 'geen-email']);

    $this->actingAs(salesUser())
        ->post(route('quotes.store'), offertePayload($products, $customer, ['machine_product_id' => $products['beans']->id]))
        ->assertSessionHasErrors(['customer_id', 'machine_product_id']);

    $this->assertDatabaseCount('quotes', 0);
});

test('a stored offerte keeps its prices when the product prices change', function () {
    $products = offerteProducts();
    $this->actingAs(salesUser())->post(route('quotes.store'), offertePayload($products, Customer::factory()->create()));
    $products['machine']->update(['price' => 999]);

    $this->get(route('quotes.show', Quote::sole()))
        ->assertOk()
        ->assertSeeText('€ 300,00')
        ->assertDontSeeText('999');

    $this->get(route('quotes.index'))->assertOk()->assertSeeText('Openstaand');
});
