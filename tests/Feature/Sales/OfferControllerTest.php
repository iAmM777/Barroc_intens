<?php

use App\Mail\QuoteInvitation;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

function offerCustomer(array $overrides = []): Customer
{
    return Customer::query()->create(array_merge([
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
    ], $overrides));
}

function offerProduct(array $overrides = []): Product
{
    return Product::query()->create(array_merge([
        'article_number' => 'MACHINE-001',
        'name' => 'Barroc Espresso',
        'category' => 'machine',
        'price' => 45.50,
        'installation_cost' => 125,
        'stock_quantity' => 5,
    ], $overrides));
}

function sentOffer(Customer $customer, User $creator, Product $product, array $overrides = []): array
{
    $token = Str::random(64);
    $quote = Quote::query()->create(array_merge([
        'customer_id' => $customer->id,
        'created_by' => $creator->id,
        'payment_interval' => 'maandelijks',
        'status' => 'verzonden',
        'sent_at' => now(),
    ], $overrides));
    $quote->forceFill([
        'signing_token_hash' => hash('sha256', $token),
    ])->save();
    $quote->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 45.50,
        'installation_cost' => 125,
    ]);

    return [$quote, $token];
}

it('shows Sales the status overview for open, sent, signed, and rejected quotes', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();

    foreach (['openstaand', 'verzonden', 'ondertekend', 'afgewezen'] as $status) {
        Quote::query()->create([
            'customer_id' => $customer->id,
            'created_by' => $salesUser->id,
            'payment_interval' => 'maandelijks',
            'status' => $status,
        ]);
    }

    $response = $this->actingAs($salesUser)
        ->get(route('sales.offers.index'));

    $response->assertOk()
        ->assertSeeText('Openstaand')
        ->assertSeeText('Verzonden')
        ->assertSeeText('Ondertekend')
        ->assertSeeText('Afgewezen');
});

it('shows Sales the quote form with available products', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    offerProduct();

    $response = $this->actingAs($salesUser)
        ->get(route('sales.offers.create'));

    $response->assertOk()
        ->assertSeeText('Nieuwe offerte')
        ->assertSeeText('Barroc Espresso')
        ->assertSeeText('Machines en koffiebonen');
});

it('creates an open quote with catalog prices and the selected customer', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $machine = offerProduct();
    $beans = offerProduct([
        'article_number' => 'BEANS-001',
        'name' => 'Espressobonen',
        'category' => 'koffiebonen',
        'price' => 18.25,
        'installation_cost' => 0,
    ]);

    $response = $this->actingAs($salesUser)->post(route('sales.offers.store'), [
        'customer_id' => $customer->id,
        'payment_interval' => 'maandelijks',
        'intake_notes' => 'Levering in overleg.',
        'items' => [
            ['product_id' => $machine->id, 'quantity' => 2],
            ['product_id' => $beans->id, 'quantity' => 3],
        ],
    ]);

    $quote = Quote::query()->firstOrFail();
    $response->assertRedirect(route('sales.offers.show', $quote));
    $this->assertDatabaseHas('quotes', [
        'id' => $quote->id,
        'customer_id' => $customer->id,
        'created_by' => $salesUser->id,
        'status' => 'openstaand',
    ]);
    $this->assertDatabaseHas('quote_items', [
        'quote_id' => $quote->id,
        'product_id' => $machine->id,
        'quantity' => 2,
        'unit_price' => '45.50',
        'installation_cost' => '125.00',
    ]);
    $this->assertDatabaseHas('quote_items', [
        'quote_id' => $quote->id,
        'product_id' => $beans->id,
        'quantity' => 3,
        'unit_price' => '18.25',
    ]);
});

it('requires at least one product before creating a quote', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();

    $response = $this->actingAs($salesUser)
        ->from(route('sales.offers.create'))
        ->post(route('sales.offers.store'), [
            'customer_id' => $customer->id,
            'payment_interval' => 'maandelijks',
            'items' => [
                ['product_id' => '', 'quantity' => ''],
            ],
        ]);

    $response->assertSessionHasErrors('items');
    expect(session('errors')->get('items'))
        ->toContain('Voeg minimaal één machine of koffieboonproduct toe.');
    $this->assertDatabaseCount('quotes', 0);
});

it('does not allow spare parts in a machine and coffee bean offer', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $part = offerProduct([
        'article_number' => 'PART-001',
        'name' => 'Reserveonderdeel',
        'category' => 'onderdeel',
    ]);

    $response = $this->actingAs($salesUser)
        ->from(route('sales.offers.create'))
        ->post(route('sales.offers.store'), [
            'customer_id' => $customer->id,
            'payment_interval' => 'maandelijks',
            'items' => [
                ['product_id' => $part->id, 'quantity' => 1],
            ],
        ]);

    $response->assertSessionHasErrors('items');
    expect(session('errors')->get('items'))
        ->toContain('Een geselecteerd product is niet beschikbaar als machine of koffiebonen.');
    $this->assertDatabaseCount('quotes', 0);
});

it('forbids other departments from managing sales offers', function () {
    $financeUser = User::factory()->inDepartment('Finance')->create();

    $this->actingAs($financeUser)
        ->get(route('sales.offers.index'))
        ->assertForbidden();
});

it('redirects guests away from the sales offer overview', function () {
    $this->get(route('sales.offers.index'))
        ->assertRedirect(route('login'));
});

it('emails the customer a one-time signing link and marks the quote sent', function () {
    Mail::fake();
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer([
        'company_name' => '<script>attack()</script>',
        'contact_name' => '<img src=x>',
    ]);
    $product = offerProduct();
    $quote = Quote::query()->create([
        'customer_id' => $customer->id,
        'created_by' => $salesUser->id,
        'payment_interval' => 'maandelijks',
        'status' => 'openstaand',
    ]);
    $quote->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => $product->price,
        'installation_cost' => $product->installation_cost,
    ]);

    $response = $this->actingAs($salesUser)
        ->post(route('sales.offers.send', $quote));

    $response->assertRedirect()
        ->assertSessionHas('status', 'De offerte is per e-mail verzonden.');
    $this->assertDatabaseHas('quotes', [
        'id' => $quote->id,
        'status' => 'verzonden',
    ]);
    expect($quote->fresh()->sent_at)->not->toBeNull();
    expect($quote->fresh()->signing_token_hash)->toHaveLength(64);
    Mail::assertSent(QuoteInvitation::class, function (QuoteInvitation $mail) use ($customer, $quote): bool {
        $html = $mail->render();

        return $mail->hasTo($customer->email)
            && $mail->quote->is($quote)
            && str_contains($mail->signingUrl, '/offers/'.$quote->id.'/sign/')
            && str_contains($html, '&lt;script&gt;attack()&lt;/script&gt;')
            && ! str_contains($html, '<script>attack()</script>');
    });
});

it('shows the offer and signing controls to a recipient with the valid email token', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $product = offerProduct();
    [$quote, $token] = sentOffer($customer, $salesUser, $product);

    $response = $this->get(route('offers.sign', ['quote' => $quote, 'token' => $token]));

    $response->assertOk()
        ->assertSeeText('Voorbeeld BV')
        ->assertSeeText('Barroc Espresso')
        ->assertSeeText('Offerte ondertekenen')
        ->assertSeeText('Offerte afwijzen')
        ->assertSeeText('Afdrukken / opslaan als PDF');
});

it('creates a signed contract with the captured name and timestamp', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $product = offerProduct();
    [$quote, $token] = sentOffer($customer, $salesUser, $product);
    $this->travelTo('2026-12-08 10:00:00');

    $response = $this->post(route('offers.sign.store', ['quote' => $quote, 'token' => $token]), [
        'signed_by_name' => 'Robin de Vries',
    ]);

    $response->assertOk()
        ->assertSeeText('Offerte ondertekend')
        ->assertSeeText('CON-2026-'.str_pad((string) $quote->id, 6, '0', STR_PAD_LEFT));
    $contract = Contract::query()->firstOrFail();
    $this->assertDatabaseHas('quotes', [
        'id' => $quote->id,
        'status' => 'ondertekend',
        'signing_token_hash' => null,
    ]);
    $this->assertDatabaseHas('contracts', [
        'id' => $contract->id,
        'quote_id' => $quote->id,
        'signed_by_name' => 'Robin de Vries',
        'signed_at' => '2026-12-08 10:00:00',
        'status' => 'ondertekend',
    ]);
    $this->assertDatabaseHas('contract_items', [
        'contract_id' => $contract->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'monthly_price' => '45.50',
        'installation_cost' => '125.00',
    ]);
    $this->get(route('offers.sign', ['quote' => $quote, 'token' => $token]))
        ->assertNotFound();
});

it('rejects invalid signing links without changing the quote', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $product = offerProduct();
    [$quote] = sentOffer($customer, $salesUser, $product);

    $this->post(route('offers.sign.store', ['quote' => $quote, 'token' => 'invalid-token']), [
        'signed_by_name' => 'Robin de Vries',
    ])->assertNotFound();

    $this->assertDatabaseHas('quotes', [
        'id' => $quote->id,
        'status' => 'verzonden',
    ]);
    $this->assertDatabaseCount('contracts', 0);
});

it('records a rejection and invalidates the signing link', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $product = offerProduct();
    [$quote, $token] = sentOffer($customer, $salesUser, $product);

    $response = $this->post(route('offers.sign.reject', ['quote' => $quote, 'token' => $token]));

    $response->assertOk()
        ->assertSeeText('Offerte afgewezen');
    $this->assertDatabaseHas('quotes', [
        'id' => $quote->id,
        'status' => 'afgewezen',
        'signing_token_hash' => null,
    ]);
    $this->assertDatabaseCount('contracts', 0);
    $this->get(route('offers.sign', ['quote' => $quote, 'token' => $token]))
        ->assertNotFound();
});

it('links a signed revision contract to its previous contract', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $product = offerProduct();
    $previousContract = Contract::query()->create([
        'contract_number' => 'CON-OLD-001',
        'customer_id' => $customer->id,
        'start_date' => '2026-01-01',
        'status' => 'ondertekend',
    ]);
    $previousContract->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'monthly_price' => 45.50,
        'installation_cost' => 125,
    ]);

    $response = $this->actingAs($salesUser)->post(route('sales.offers.store'), [
        'customer_id' => $customer->id,
        'previous_contract_id' => $previousContract->id,
        'payment_interval' => 'maandelijks',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 3],
        ],
    ]);

    $quote = Quote::query()->firstOrFail();
    $response->assertRedirect(route('sales.offers.show', $quote));
    expect($quote->previous_contract_id)->toBe($previousContract->id);

    $token = Str::random(64);
    $quote->forceFill([
        'status' => 'verzonden',
        'signing_token_hash' => hash('sha256', $token),
    ])->save();
    $this->post(route('offers.sign.store', ['quote' => $quote, 'token' => $token]), [
        'signed_by_name' => 'Robin de Vries',
    ])->assertOk();

    $this->assertDatabaseHas('contracts', [
        'quote_id' => $quote->id,
        'previous_contract_id' => $previousContract->id,
        'status' => 'ondertekend',
    ]);
});

it('rejects a contract revision linked to a different customer', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer();
    $otherCustomer = offerCustomer([
        'company_name' => 'Ander bedrijf BV',
        'email' => 'ander@example.test',
    ]);
    $product = offerProduct();
    $previousContract = Contract::query()->create([
        'contract_number' => 'CON-OTHER-001',
        'customer_id' => $otherCustomer->id,
        'start_date' => '2026-01-01',
        'status' => 'ondertekend',
    ]);

    $response = $this->actingAs($salesUser)
        ->from(route('sales.offers.create'))
        ->post(route('sales.offers.store'), [
            'customer_id' => $customer->id,
            'previous_contract_id' => $previousContract->id,
            'payment_interval' => 'maandelijks',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

    $response->assertSessionHasErrors('previous_contract_id');
    expect(session('errors')->get('previous_contract_id'))
        ->toContain('Kies een ondertekend contract van deze klant.');
    $this->assertDatabaseCount('quotes', 0);
});

it('escapes customer content in the printable offer', function () {
    $salesUser = User::factory()->inDepartment('Sales')->create();
    $customer = offerCustomer([
        'company_name' => '<script>alert(1)</script>',
    ]);
    $product = offerProduct();
    [$quote] = sentOffer($customer, $salesUser, $product, [
        'intake_notes' => '<script>run()</script>',
    ]);

    $response = $this->actingAs($salesUser)
        ->get(route('sales.offers.show', $quote));

    $response->assertOk()
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertSee('&lt;script&gt;run()&lt;/script&gt;', false)
        ->assertDontSee('<script>run()</script>', false)
        ->assertSeeText('Afdrukken / opslaan als PDF');
});
