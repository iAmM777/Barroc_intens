<x-app-layout>
    <x-slot name="header">Afdelingen</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($departments as $department)
                <div class="bg-white shadow-sm sm:rounded-lg border-t-4 border-barroc-yellow">
                    <div class="px-6 py-4 flex items-center justify-between">
                        <h3 class="font-display text-2xl uppercase tracking-wide">{{ $department->name }}</h3>
                        <span class="text-sm text-gray-600">{{ $department->users_count }} medewerker(s)</span>
                    </div>

                    <ul class="px-6 pb-4 divide-y divide-gray-100 text-sm">
                        @forelse ($department->users as $user)
                            <li class="py-2 flex items-center justify-between">
                                <span>
                                    {{ $user->name }}
                                    @if ($user->is_manager)
                                        <span class="ms-1 text-xs font-semibold uppercase">Leidinggevende</span>
                                    @endif
                                    @unless ($user->is_active)
                                        <span class="ms-1 text-xs text-gray-500">(gedeactiveerd)</span>
                                    @endunless
                                </span>
                                <a href="{{ route('accounts.edit', $user) }}" class="underline hover:text-gray-600">Bewerken</a>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Geen medewerkers.</li>
                        @endforelse
                    </ul>

                    @if ($dashboardRoute = \App\Models\Department::DASHBOARD_ROUTES[$department->name] ?? null)
                        <div class="px-6 py-3 border-t border-gray-100 text-sm">
                            <a href="{{ route($dashboardRoute) }}" class="underline hover:text-gray-600">Naar dashboard</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
