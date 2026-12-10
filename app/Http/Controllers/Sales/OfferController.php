<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Mail\QuoteInvitation;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(): View
    {
        $quotes = Quote::query()
            ->with(['customer', 'contracts'])
            ->latest('id')
            ->paginate(20);

        return view('Sales.offers.index', compact('quotes'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::query()
            ->orderBy('company_name')
            ->get(['id', 'company_name', 'email']);
        $products = Product::query()
            ->whereIn('category', ['machine', 'koffiebonen'])
            ->orderBy('name')
            ->get(['id', 'name', 'category', 'price', 'installation_cost']);
        $previousContracts = Contract::query()
            ->with(['customer', 'items.product'])
            ->where('status', 'ondertekend')
            ->latest('id')
            ->get();
        $selectedPreviousContract = $previousContracts->firstWhere(
            'id',
            $request->integer('previous_contract_id'),
        );
        $initialItems = $selectedPreviousContract
            ? $selectedPreviousContract->items->map(fn ($item): array => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ])->all()
            : [['product_id' => '', 'quantity' => 1]];
        $formItems = old('items', $initialItems);

        return view('Sales.offers.create', compact(
            'customers',
            'products',
            'previousContracts',
            'selectedPreviousContract',
            'formItems',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'previous_contract_id' => ['nullable', 'integer', 'exists:contracts,id'],
            'payment_interval' => ['required', Rule::in(['maandelijks', 'driemaandelijks'])],
            'intake_notes' => ['nullable', 'string', 'max:10000'],
            'items' => ['required', 'array', 'max:10'],
            'items.*' => ['required', 'array'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $items = array_values(array_filter(
            $validated['items'],
            static fn (array $item): bool => filled($item['product_id'] ?? null),
        ));

        if ($items === []) {
            throw ValidationException::withMessages([
                'items' => 'Voeg minimaal één machine of koffieboonproduct toe.',
            ]);
        }

        if (isset($validated['previous_contract_id']) && ! Contract::query()
            ->whereKey($validated['previous_contract_id'])
            ->where('customer_id', $validated['customer_id'])
            ->where('status', 'ondertekend')
            ->exists()) {
            throw ValidationException::withMessages([
                'previous_contract_id' => 'Kies een ondertekend contract van deze klant.',
            ]);
        }

        foreach ($items as $item) {
            if (! filled($item['quantity'] ?? null)) {
                throw ValidationException::withMessages([
                    'items' => 'Vul voor ieder geselecteerd product een aantal in.',
                ]);
            }
        }

        $quote = DB::transaction(function () use ($request, $validated, $items): Quote {
            $quote = Quote::query()->create([
                'customer_id' => $validated['customer_id'],
                'created_by' => $request->user()->id,
                'previous_contract_id' => $validated['previous_contract_id'] ?? null,
                'intake_notes' => $validated['intake_notes'] ?? null,
                'payment_interval' => $validated['payment_interval'],
                'status' => 'openstaand',
            ]);
            $products = Product::query()
                ->whereKey(array_column($items, 'product_id'))
                ->whereIn('category', ['machine', 'koffiebonen'])
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Een geselecteerd product is niet beschikbaar als machine of koffiebonen.',
                    ]);
                }

                $quote->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'installation_cost' => $product->installation_cost,
                ]);
            }

            return $quote;
        });

        return redirect()
            ->route('sales.offers.show', $quote)
            ->with('status', 'De offerte is aangemaakt en kan nu per e-mail worden verstuurd.');
    }

    public function show(Quote $quote): View
    {
        $quote->load([
            'customer',
            'creator',
            'items.product',
            'previousContract',
        ]);
        $contract = $quote->contracts()->with('items.product')->latest('id')->first();

        return view('Sales.offers.show', compact('quote', 'contract'));
    }

    public function send(Quote $quote): RedirectResponse
    {
        if (! in_array($quote->status, ['openstaand', 'verzonden'], true)) {
            return back()->with('status', 'Deze offerte kan niet meer worden verstuurd.');
        }

        $quote->load(['customer', 'items.product', 'previousContract']);
        $token = Str::random(64);
        $signingUrl = route('offers.sign', ['quote' => $quote, 'token' => $token]);

        DB::transaction(function () use ($quote, $token, $signingUrl): void {
            $lockedQuote = Quote::query()->lockForUpdate()->findOrFail($quote->id);

            if (! in_array($lockedQuote->status, ['openstaand', 'verzonden'], true)) {
                return;
            }

            $lockedQuote->forceFill([
                'status' => 'verzonden',
                'sent_at' => now(),
                'signing_token_hash' => hash('sha256', $token),
            ])->save();

            Mail::to($quote->customer->email)->send(new QuoteInvitation($quote, $signingUrl));
        });

        if ($quote->fresh()->status !== 'verzonden') {
            return back()->with('status', 'Deze offerte kan niet meer worden verstuurd.');
        }

        return back()->with('status', 'De offerte is per e-mail verzonden.');
    }

    public function signing(Quote $quote, string $token): View
    {
        $this->ensureSigningLinkIsValid($quote, $token);
        abort_unless($quote->status === 'verzonden', 404);

        $quote->load(['customer', 'items.product', 'previousContract']);

        return view('offers.sign', compact('quote', 'token'));
    }

    public function sign(Request $request, Quote $quote, string $token): View
    {
        $this->ensureSigningLinkIsValid($quote, $token);
        $validated = $request->validate([
            'signed_by_name' => ['required', 'string', 'max:255'],
        ], [
            'signed_by_name.required' => 'Vul uw naam in om de offerte te ondertekenen.',
        ]);

        $contractNumber = DB::transaction(function () use ($quote, $token, $validated): string {
            $lockedQuote = Quote::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($quote->id);
            $this->ensureSigningLinkIsValid($lockedQuote, $token);
            abort_unless($lockedQuote->status === 'verzonden', 404);

            $signedAt = now();
            $contract = $lockedQuote->contracts()->create([
                'contract_number' => 'CON-'.$signedAt->format('Y').'-'.str_pad(
                    (string) $lockedQuote->id,
                    6,
                    '0',
                    STR_PAD_LEFT,
                ),
                'customer_id' => $lockedQuote->customer_id,
                'quote_id' => $lockedQuote->id,
                'previous_contract_id' => $lockedQuote->previous_contract_id,
                'payment_interval' => $lockedQuote->payment_interval,
                'start_date' => $signedAt->toDateString(),
                'status' => 'ondertekend',
                'signed_by_name' => $validated['signed_by_name'],
                'signed_at' => $signedAt,
            ]);

            foreach ($lockedQuote->items as $item) {
                $contract->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'monthly_price' => $item->unit_price,
                    'installation_cost' => $item->installation_cost,
                ]);
            }

            $lockedQuote->forceFill([
                'status' => 'ondertekend',
                'signing_token_hash' => null,
            ])->save();

            return $contract->contract_number;
        });

        return view('offers.result', [
            'heading' => 'Offerte ondertekend',
            'message' => 'Dank u. Uw ondertekende contract is vastgelegd.',
            'reference' => $contractNumber,
        ]);
    }

    public function reject(Quote $quote, string $token): View
    {
        $this->ensureSigningLinkIsValid($quote, $token);

        DB::transaction(function () use ($quote, $token): void {
            $lockedQuote = Quote::query()->lockForUpdate()->findOrFail($quote->id);
            $this->ensureSigningLinkIsValid($lockedQuote, $token);
            abort_unless($lockedQuote->status === 'verzonden', 404);

            $lockedQuote->forceFill([
                'status' => 'afgewezen',
                'signing_token_hash' => null,
            ])->save();
        });

        return view('offers.result', [
            'heading' => 'Offerte afgewezen',
            'message' => 'Uw afwijzing is geregistreerd. Bedankt voor uw reactie.',
            'reference' => 'Offerte #'.$quote->id,
        ]);
    }

    private function ensureSigningLinkIsValid(Quote $quote, string $token): void
    {
        abort_unless(
            $quote->signing_token_hash !== null
                && hash_equals($quote->signing_token_hash, hash('sha256', $token)),
            404,
        );
    }
}
