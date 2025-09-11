<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mijn reserveringen</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-md rounded p-6">
           @foreach($reserveringen as $reservering)
    <div class="mb-4 p-4 border rounded">
        <p><strong>Les:</strong> {{ $reservering->les->naam }}</p>
        <p><strong>Datum:</strong> {{ $reservering->les->datum }}</p>
        <p><strong>starttijd:</strong> {{ $reservering->les->starttijd }}</p>
        <p><strong>eindtijd:</strong> {{ $reservering->les->eindtijd }}</p>
        

        <form action="{{ route('reserveringen.destroy', $reservering->id) }}" method="POST" class="mt-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-black font-bold py-1 px-2 rounded">
                Annuleer
            </button>
        </form>
    </div>
@endforeach
        </div>
    </div>
</x-app-layout>
