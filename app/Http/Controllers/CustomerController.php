<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    private const STATUS_LABELS = [
        'prospect' => 'Prospect',
        'actief' => 'Actief',
        'opgezegd' => 'Opgezegd / niet-actief',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS_LABELS))],
        ]);

        $customers = Customer::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('company_name', 'like', "%{$search}%")
                        ->orWhere('contact_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->orderBy('company_name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'filters' => $filters,
            'statuses' => self::STATUS_LABELS,
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('Sales.edit-customer', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'kvk_number' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_postal_code' => ['required', 'string', 'max:255'],
            'billing_city' => ['required', 'string', 'max:255'],
            'delivery_street' => ['required', 'string', 'max:255'],
            'delivery_postal_code' => ['required', 'string', 'max:255'],
            'delivery_city' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'in:factuur,automatische_incasso'],
            'status' => ['required', 'in:prospect,actief,opgezegd'],
        ]));

        return redirect()
            ->route('customers.index')
            ->with('status', 'Klantgegevens zijn bijgewerkt.');
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'kvk_number' => ['nullable', 'string', 'max:50'],
            'vat_number' => ['nullable', 'string', 'max:50'],
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_postal_code' => ['required', 'string', 'max:20'],
            'billing_city' => ['required', 'string', 'max:255'],
            'delivery_street' => ['required', 'string', 'max:255'],
            'delivery_postal_code' => ['required', 'string', 'max:20'],
            'delivery_city' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in(['factuur', 'automatische_incasso'])],
        ], [
            'company_name.required' => 'Vul de bedrijfsnaam in.',
            'contact_name.required' => 'Vul de naam van de contactpersoon in.',
            'email.required' => 'Vul een e-mailadres in.',
            'email.email' => 'Vul een geldig e-mailadres in.',
            'phone.required' => 'Vul een telefoonnummer in.',
            'billing_street.required' => 'Vul de straat en het huisnummer van het factuuradres in.',
            'billing_postal_code.required' => 'Vul de postcode van het factuuradres in.',
            'billing_city.required' => 'Vul de plaats van het factuuradres in.',
            'delivery_street.required' => 'Vul de straat en het huisnummer van het afleveradres in.',
            'delivery_postal_code.required' => 'Vul de postcode van het afleveradres in.',
            'delivery_city.required' => 'Vul de plaats van het afleveradres in.',
            'payment_method.required' => 'Kies een betaalwijze.',
            'payment_method.in' => 'Kies een geldige betaalwijze.',
        ]);

        Customer::create([
            ...$validated,
            'status' => 'prospect',
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'De klant/prospect is aangemaakt.');
    }
}
