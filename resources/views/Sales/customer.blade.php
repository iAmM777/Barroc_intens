<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-3xl font-semibold uppercase leading-tight tracking-wide text-barroc-black">
            Klanten
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-md bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden border-t-4 border-barroc-gold bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-barroc-black">Bedrijf</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-barroc-black">Contact</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-barroc-black">Factuuradres</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-barroc-black">Bezorgadres</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-barroc-black">Status</th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Bewerken</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($customers as $customer)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-medium text-barroc-black">{{ $customer->company_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $customer->email }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                        <div>{{ $customer->contact_name }}</div>
                                        <div>{{ $customer->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $customer->billing_street }}<br>
                                        {{ $customer->billing_postal_code }} {{ $customer->billing_city }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $customer->delivery_street }}<br>
                                        {{ $customer->delivery_postal_code }} {{ $customer->delivery_city }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">{{ ucfirst($customer->status) }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <a href="{{ route('customers.edit', $customer) }}" class="font-semibold text-barroc-black underline decoration-barroc-gold decoration-2 underline-offset-4 hover:text-yellow-700">
                                            Bewerken
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        Er zijn nog geen klanten.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>