<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <span>Accountbeheer</span>
            <a href="{{ route('accounts.create') }}" class="inline-flex items-center px-4 py-2 bg-barroc-yellow rounded-md font-sans font-semibold text-xs text-barroc-dark uppercase tracking-widest hover:bg-barroc-yellow-dark">
                Nieuwe medewerker
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-barroc-dark text-white text-left uppercase tracking-wider text-xs">
                        <tr>
                            <th class="px-6 py-3">Naam</th>
                            <th class="px-6 py-3">E-mailadres</th>
                            <th class="px-6 py-3">Afdeling</th>
                            <th class="px-6 py-3">Rol</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-6 py-3 font-medium">{{ $user->name }}</td>
                                <td class="px-6 py-3">{{ $user->email }}</td>
                                <td class="px-6 py-3">{{ $user->department->name }}</td>
                                <td class="px-6 py-3">{{ $user->is_manager ? 'Leidinggevende' : 'Medewerker' }}</td>
                                <td class="px-6 py-3">{{ $user->is_active ? 'Actief' : 'Gedeactiveerd' }}</td>
                                <td class="px-6 py-3 text-end">
                                    <a href="{{ route('accounts.edit', $user) }}" class="underline hover:text-gray-600">Bewerken</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
