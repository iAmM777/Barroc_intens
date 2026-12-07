<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Klantenoverzicht
            </h2>
            <a href="{{ route('customers.create') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Nieuwe klant/prospect
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('status'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <section class="rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('customers.index') }}" class="grid grid-cols-1 items-end gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <x-input-label for="search" value="Zoeken" />
                        <x-text-input
                            id="search"
                            name="search"
                            type="search"
                            class="mt-1 block w-full"
                            :value="$filters['search'] ?? ''"
                            placeholder="Bedrijfsnaam, contactpersoon, e-mail of telefoon"
                        />
                    </div>
                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Alle statussen</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-3 sm:col-span-3">
                        <x-primary-button>Zoeken</x-primary-button>
                        @if (! empty($filters['search']) || ! empty($filters['status']))
                            <a href="{{ route('customers.index') }}" class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                                Wissen
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            <section class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Bedrijf</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Contactpersoon</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Contactgegevens</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Factuuradres</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wide text-gray-500">
                                    Acties
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($customers as $customer)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ $customer->company_name }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ $customer->contact_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div>{{ $customer->email }}</div>
                                        <div class="text-gray-500">{{ $customer->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <div>{{ $customer->billing_street }}</div>
                                        <div>{{ $customer->billing_postal_code }} {{ $customer->billing_city }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-blue-100 text-blue-800' => $customer->status === 'prospect',
                                            'bg-green-100 text-green-800' => $customer->status === 'actief',
                                            'bg-gray-100 text-gray-700' => $customer->status === 'opgezegd',
                                        ])>
                                            {{ $statuses[$customer->status] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex justify-end gap-4">
                                            <a href="{{ route('customers.show', $customer) }}" class="min-h-11 inline-flex items-center font-semibold text-indigo-700 underline decoration-indigo-300 decoration-2 underline-offset-4 hover:text-indigo-900">
                                                Bekijken
                                            </a>
                                            <a href="{{ route('customers.edit', $customer) }}" class="min-h-11 inline-flex items-center font-semibold text-gray-700 underline decoration-gray-300 decoration-2 underline-offset-4 hover:text-gray-900">
                                            Bewerken
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Geen klanten gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($customers->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $customers->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
