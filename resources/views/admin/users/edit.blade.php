<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bewerk gebruiker</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 bg-white shadow-md rounded p-6">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Naam</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="mt-1 block w-full border-gray-300 rounded">
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="mt-1 block w-full border-gray-300 rounded">
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Rol</label>
                    <select name="role" class="mt-1 block w-full border-gray-300 rounded">
                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <button type="submit" class="bg-blue-500 text-black px-4 py-2 rounded">Opslaan</button>
            </form>
        </div>
    </div>
</x-app-layout>
