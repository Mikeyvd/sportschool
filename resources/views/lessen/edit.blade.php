<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Les bewerken</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('lessen.update', $les->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700">Naam</label>
                    <input type="text" name="naam" value="{{ old('naam', $les->naam) }}" class="w-full border rounded px-3 py-2">
                    @error('naam') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Omschrijving</label>
                    <textarea name="omschrijving" class="w-full border rounded px-3 py-2">{{ old('omschrijving', $les->omschrijving) }}</textarea>
                    @error('omschrijving') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Datum</label>
                    <input type="date" name="datum" value="{{ old('datum', $les->datum) }}" class="w-full border rounded px-3 py-2">
                    @error('datum') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Starttijd</label>
                    <input type="time" name="starttijd" value="{{ old('starttijd', $les->starttijd) }}" class="w-full border rounded px-3 py-2">
                    @error('starttijd') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Eindtijd</label>
                    <input type="time" name="eindtijd" value="{{ old('eindtijd', $les->eindtijd) }}" class="w-full border rounded px-3 py-2">
                    @error('eindtijd') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Max deelnemers</label>
                    <input type="number" name="max_deelnemers" value="{{ old('max_deelnemers', $les->max_deelnemers) }}" class="w-full border rounded px-3 py-2">
                    @error('max_deelnemers') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Les bijwerken</button>
            </form>
        </div>
    </div>
</x-app-layout>
