<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gebruiker bewerken') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block">Naam</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2">
                        @error('name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2">
                        @error('email') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block">Nieuw wachtwoord (optioneel)</label>
                        <input type="password" name="password" class="w-full border rounded px-3 py-2">
                        @error('password') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block">Rol</label>
                        <select name="rolename" class="w-full border rounded px-3 py-2">
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected(old('rolename', $user->rolename) === $role)>
                                    {{ ucfirst($role) }}
                                </option>
                            @endforeach
                        </select>
                        @error('rolename') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('users.index') }}" class="px-4 py-2 border rounded">Annuleren</a>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Opslaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
