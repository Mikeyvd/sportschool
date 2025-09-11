<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mijn Rooster</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white shadow-md rounded p-6">
            <h3 class="text-2xl font-bold mb-4">Overzicht van je lessen</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($reserveringen as $reservering)
                    <div class="p-4 border rounded shadow-sm">
                        <p><strong>Les:</strong> {{ $reservering->les->naam }}</p>
                        <p><strong>Datum:</strong> {{ $reservering->les->datum }}</p>
                        <p><strong>Starttijd:</strong> {{ $reservering->les->starttijd }}</p>
                        <p><strong>Eindtijd:</strong> {{ $reservering->les->eindtijd }}</p>
                        <p><strong>Omschrijving:</strong> {{ $reservering->les->omschrijving }}</p>
                    </div>
                @empty
                    <p>Je hebt nog geen lessen gereserveerd.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
