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

    public function show(Request $request, Customer $customer): View
    {
        $tabs = [
            'timeline' => 'Tijdlijn',
            'notes' => 'Notities',
            'appointments' => 'Afspraken',
            'quotes' => 'Offertes',
            'contracts' => 'Contracten',
            'orders' => 'Bestellingen',
            'tickets' => 'Storingen',
        ];
        $validated = $request->validate([
            'tab' => ['nullable', Rule::in(array_keys($tabs))],
        ]);
        $customer->load([
            'notes.user',
            'maintenanceAppointments.ticket',
            'quotes',
            'contracts',
            'orders',
            'maintenanceTickets.product',
        ]);

        $timeline = collect()
            ->concat($customer->notes->map(fn ($note): array => [
                'type' => 'notes',
                'date' => $note->created_at,
                'title' => 'Gespreksnotitie',
                'detail' => 'Notitie van '.$note->user->name,
                'description' => $note->note,
                'status' => null,
                'follow_up' => $note->appointment_date,
            ]))
            ->concat($customer->maintenanceAppointments->map(fn ($appointment): array => [
                'type' => 'appointments',
                'date' => $appointment->start_time,
                'title' => match ($appointment->appointment_type) {
                    'levering_installatie' => 'Levering / installatie',
                    'periodieke_keuring' => 'Periodieke keuring',
                    'storing' => 'Storingsafspraak',
                    default => 'Afspraak',
                },
                'detail' => 'Tot '.$appointment->end_time->format('d-m-Y H:i'),
                'description' => $appointment->ticket?->description,
                'status' => ucfirst(str_replace('_', ' ', $appointment->status)),
                'follow_up' => null,
            ]))
            ->concat($customer->quotes->map(fn ($quote): array => [
                'type' => 'quotes',
                'date' => $quote->sent_at ?? $quote->created_at,
                'title' => 'Offerte #'.$quote->id,
                'detail' => null,
                'description' => $quote->intake_notes,
                'status' => ucfirst(str_replace('_', ' ', $quote->status)),
                'follow_up' => null,
            ]))
            ->concat($customer->contracts->map(fn ($contract): array => [
                'type' => 'contracts',
                'date' => $contract->signed_at ?? $contract->start_date,
                'title' => 'Contract '.$contract->contract_number,
                'detail' => 'Startdatum '.$contract->start_date->format('d-m-Y'),
                'description' => $contract->end_date
                    ? 'Einddatum '.$contract->end_date->format('d-m-Y')
                    : null,
                'status' => ucfirst(str_replace('_', ' ', $contract->status)),
                'follow_up' => null,
            ]))
            ->concat($customer->orders->map(fn ($order): array => [
                'type' => 'orders',
                'date' => $order->created_at,
                'title' => 'Bestelling '.$order->order_number,
                'detail' => null,
                'description' => null,
                'status' => ucfirst(str_replace('_', ' ', $order->status)),
                'follow_up' => null,
            ]))
            ->concat($customer->maintenanceTickets->map(fn ($ticket): array => [
                'type' => 'tickets',
                'date' => $ticket->created_at,
                'title' => 'Storing'.($ticket->product ? ' - '.$ticket->product->name : ''),
                'detail' => $ticket->resolved_at
                    ? 'Opgelost op '.$ticket->resolved_at->format('d-m-Y H:i')
                    : null,
                'description' => trim(($ticket->error_code ? $ticket->error_code."\n" : '').$ticket->description),
                'status' => ucfirst(str_replace('_', ' ', $ticket->status)),
                'follow_up' => null,
            ]))
            ->sortByDesc(fn (array $event) => $event['date']->getTimestamp())
            ->values();

        $activeTab = $validated['tab'] ?? 'timeline';
        $events = $activeTab === 'timeline'
            ? $timeline
            : $timeline->where('type', $activeTab)->values();

        return view('customers.show', [
            'customer' => $customer,
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'events' => $events,
        ]);
    }

    public function storeNote(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:10000'],
            'appointment_date' => ['nullable', 'date'],
        ], [
            'note.required' => 'Vul een gespreksnotitie in.',
            'note.max' => 'Een gespreksnotitie mag maximaal 10.000 tekens bevatten.',
            'appointment_date.date' => 'Vul een geldige datum en tijd in.',
        ]);

        $customer->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $validated['note'],
            'appointment_date' => $validated['appointment_date'] ?? null,
        ]);

        return redirect()
            ->route('customers.show', ['customer' => $customer, 'tab' => 'notes'])
            ->with('status', 'Gespreksnotitie toegevoegd.');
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
