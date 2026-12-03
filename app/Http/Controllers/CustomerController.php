<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('Sales.customer', [
            'customers' => Customer::query()->orderBy('company_name')->get(),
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
            ->route('customerList')
            ->with('status', 'Klantgegevens zijn bijgewerkt.');
    }
}
