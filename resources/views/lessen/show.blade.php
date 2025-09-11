<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Les details</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-md rounded p-6">
            <h3 class="text-2xl font-bold mb-2">{{ $les->naam }}</h3>
            <p class="mb-2"><strong>Omschrijving:</strong> {{ $les->omschrijving }}</p>
            <p class="mb-2"><strong>Datum:</strong> {{ $les->datum }}</p>
            <p class="mb-2"><strong>Starttijd:</strong> {{ $les->starttijd }}</p>
            <p class="mb-2"><strong>Eindtijd:</strong> {{ $les->eindtijd }}</p>
            <p class="mb-2"><strong>Max deelnemers:</strong> {{ $les->max_deelnemers }}</p>

            @php
                $alGereserveerd = $les->reserveringen->contains('user_id', auth()->id());
            @endphp

            @if($alGereserveerd)
                <p class="mt-4 text-red-600 font-bold">Je bent al ingeschreven!</p>
            @else
                <form action="{{ route('reserveringen.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="les_id" value="{{ $les->id }}">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded">
                        Reserveer deze les
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
