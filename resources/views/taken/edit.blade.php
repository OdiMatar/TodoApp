<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Taak Bewerken
            </h2>
            <a href="{{ route('taken.show', $taak) }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-1"></i>Terug
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('taken.update', $taak) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titel -->
                            <div class="md:col-span-2">
                                <label for="Titel"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Titel <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="Titel" id="Titel"
                                    value="{{ old('Titel', $taak->Titel) }}"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                    required>
                                @error('Titel')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Omschrijving -->
                            <div class="md:col-span-2">
                                <label for="Omschrijving"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Omschrijving
                                </label>
                                <textarea name="Omschrijving" id="Omschrijving" rows="3"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('Omschrijving', $taak->Omschrijving) }}</textarea>
                                @error('Omschrijving')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Categorie -->
                            <div>
                                <label for="CategorieId"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Categorie
                                </label>
                                <select name="CategorieId" id="CategorieId"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">Geen categorie</option>
                                    @foreach ($categorien as $categorie)
                                        <option value="{{ $categorie->Id }}"
                                            {{ old('CategorieId', $taak->CategorieId) == $categorie->Id ? 'selected' : '' }}>
                                            {{ $categorie->Naam }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('CategorieId')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="Status"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Status
                                </label>
                                <select name="Status" id="Status"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="todo"
                                        {{ old('Status', $taak->Status) === 'todo' ? 'selected' : '' }}>Te Doen
                                    </option>
                                    <option value="in_progress"
                                        {{ old('Status', $taak->Status) === 'in_progress' ? 'selected' : '' }}>Bezig
                                    </option>
                                    <option value="done"
                                        {{ old('Status', $taak->Status) === 'done' ? 'selected' : '' }}>Voltooid
                                    </option>
                                </select>
                                @error('Status')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Prioriteit -->
                            <div>
                                <label for="Prioriteit"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Prioriteit
                                </label>
                                <select name="Prioriteit" id="Prioriteit"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="laag"
                                        {{ old('Prioriteit', $taak->Prioriteit) === 'laag' ? 'selected' : '' }}>Laag
                                    </option>
                                    <option value="normaal"
                                        {{ old('Prioriteit', $taak->Prioriteit) === 'normaal' ? 'selected' : '' }}>
                                        Normaal</option>
                                    <option value="hoog"
                                        {{ old('Prioriteit', $taak->Prioriteit) === 'hoog' ? 'selected' : '' }}>Hoog
                                    </option>
                                </select>
                                @error('Prioriteit')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Startdatum -->
                            <div>
                                <label for="Startdatum"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Startdatum
                                </label>
                                <input type="date" name="Startdatum" id="Startdatum"
                                    value="{{ old('Startdatum', $taak->Startdatum?->format('Y-m-d')) }}"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @error('Startdatum')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Einddatum -->
                            <div>
                                <label for="Einddatum"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Einddatum
                                </label>
                                <input type="date" name="Einddatum" id="Einddatum"
                                    value="{{ old('Einddatum', $taak->Einddatum?->format('Y-m-d')) }}"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @error('Einddatum')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Opmerking -->
                            <div class="md:col-span-2">
                                <label for="Opmerking"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Opmerking
                                </label>
                                <textarea name="Opmerking" id="Opmerking" rows="3"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('Opmerking', $taak->Opmerking) }}</textarea>
                                @error('Opmerking')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end mt-6 space-x-3">
                            <a href="{{ route('taken.show', $taak) }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-700 transition-colors duration-200">
                                Annuleren
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-save mr-2"></i>Opslaan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
