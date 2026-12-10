<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Mail\QuoteMail;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quote;
use App\Services\OffertePricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class QuoteController extends Controller
{
    public function __construct(private readonly OffertePricingService $pricing) {}

    public function index(): View
    {
        return view('quotes.index', [
            'quotes' => Quote::query()
                ->with('customer')
                ->latest()
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        return view('quotes.create', [
            'customers' => Customer::query()->orderBy('company_name')->orderBy('id')->get(['id', 'company_name', 'contact_name', 'email']),
            'machines' => Product::query()->where('category', 'machine')->orderBy('name')->get(['id', 'name', 'price', 'installation_cost']),
            'beans' => Product::query()->where('category', 'koffiebonen')->orderBy('name')->get(['id', 'name', 'price']),
            'selectedCustomerId' => $request->integer('customer') ?: null,
        ]);
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate(StoreQuoteRequest::pricingRules());

        return response()->json($this->priceOfferte($validated)['calculation']);
    }

    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        ['calculation' => $calculation, 'machine' => $machine, 'beans' => $beans] = $this->priceOfferte($validated);

        $quote = DB::transaction(function () use ($request, $validated, $calculation, $machine, $beans): Quote {
            $quote = Quote::create([
                'customer_id' => $validated['customer_id'],
                'created_by' => $request->user()->id,
                'intake_notes' => $validated['intake_notes'] ?? null,
                'payment_interval' => $validated['payment_interval'],
                'grind_type' => $validated['grind_type'],
                'status' => 'openstaand',
                'one_time_total' => $calculation['one_time_total'],
                'monthly_total' => $calculation['monthly_total'],
                'pricing_snapshot' => [
                    ...$calculation,
                    'interval_label' => config("offerte.payment_intervals.{$validated['payment_interval']}.label"),
                    'grind_label' => config("offerte.grind_types.{$validated['grind_type']}"),
                ],
            ]);

            $quote->items()->createMany([
                [
                    'product_id' => $machine->id,
                    'quantity' => $validated['machine_quantity'],
                    'unit_price' => $machine->price,
                    'installation_cost' => $machine->installation_cost,
                ],
                [
                    'product_id' => $beans->id,
                    'quantity' => $validated['beans_kilograms'],
                    'unit_price' => $beans->price,
                    'installation_cost' => 0,
                ],
            ]);

            return $quote;
        });

        if ($validated['status'] === 'openstaand') {
            return redirect()
                ->route('quotes.show', $quote)
                ->with('status', 'De offerte is opgeslagen als Openstaand.');
        }

        return $this->deliver($quote);
    }

    public function show(Quote $quote): View
    {
        $quote->load(['customer', 'creator']);

        return view('quotes.show', ['quote' => $quote]);
    }

    public function send(Quote $quote): RedirectResponse
    {
        if ($quote->status !== 'openstaand') {
            return redirect()
                ->route('quotes.show', $quote)
                ->with('error', 'Alleen openstaande offertes kunnen worden verzonden.');
        }

        return $this->deliver($quote);
    }

    /**
     * Recalculate from the database so the amounts can never be taken from the client.
     *
     * @param  array<string, mixed>  $validated
     * @return array{calculation: array<string, mixed>, machine: Product, beans: Product}
     */
    private function priceOfferte(array $validated): array
    {
        $machine = Product::findOrFail($validated['machine_product_id']);
        $beans = Product::findOrFail($validated['beans_product_id']);

        return [
            'calculation' => $this->pricing->calculate(
                $machine,
                (int) $validated['machine_quantity'],
                $beans,
                (int) $validated['beans_kilograms'],
                $validated['payment_interval'],
            ),
            'machine' => $machine,
            'beans' => $beans,
        ];
    }

    /**
     * Mail the offerte and only mark it as sent when the mailer accepted it.
     */
    private function deliver(Quote $quote): RedirectResponse
    {
        try {
            Mail::to($quote->customer->email)->send(new QuoteMail($quote));
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('quotes.show', $quote)
                ->with('error', 'De e-mail kon niet worden verzonden. De offerte staat nog op Openstaand; probeer het later opnieuw.');
        }

        $quote->update(['status' => 'verzonden', 'sent_at' => now()]);

        return redirect()
            ->route('quotes.show', $quote)
            ->with('status', 'De offerte is verzonden naar '.$quote->customer->email.'.');
    }
}
