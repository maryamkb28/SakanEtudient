<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Nouvelle candidature</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('candidature.store') }}" class="bg-white p-6 rounded shadow">
            @csrf
            <label class="block mb-2 font-medium">Concours</label>
            <select name="concours" class="w-full border rounded p-2 mb-4" required>
                <option value="Bachelor Informatique">Bachelor Informatique</option>
                <option value="Bachelor Marketing">Bachelor Marketing</option>
                <option value="Bachelor Finance">Bachelor Finance</option>
            </select>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Envoyer</button>
        </form>
    </div>
</x-app-layout>
