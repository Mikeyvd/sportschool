<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Lessen</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('lessen.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Les toevoegen</a>
                @endif
            @endauth

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($lessen as $les)
                    <div class="bg-white shadow-md rounded p-4 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg mb-2">{{ $les->naam }}</h3>
                            <p class="text-gray-600 mb-1"><strong>Datum:</strong> {{ $les->datum }}</p>
                            <p class="text-gray-600 mb-1"><strong>Starttijd:</strong> {{ $les->starttijd }}</p>
                            <p class="text-gray-600 mb-1"><strong>Eindtijd:</strong> {{ $les->eindtijd }}</p>
                            <p class="text-gray-600 mb-2"><strong>Max deelnemers:</strong> {{ $les->max_deelnemers }}</p>
                        </div>

                        <div class="mt-2 space-y-1">
                            <a href="{{ route('lessen.show', $les->id) }}" class="block bg-blue-500 text-black text-center py-1 rounded hover:bg-blue-600">Bekijk</a>

                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('lessen.edit', $les->id) }}" class="block bg-green-500 text-black text-center py-1 rounded hover:bg-green-600">Bewerk</a>
                                    <form action="{{ route('lessen.destroy', $les->id) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze les wilt verwijderen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-500 text-black py-1 rounded hover:bg-red-600">Verwijder</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
