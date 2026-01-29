<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Categorie Bewerken
            </h2>
            <a href="{{ route('categorien.show', $categorie) }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-1"></i>Terug
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('categorien.update', $categorie) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Naam -->
                            <div>
                                <label for="Naam"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Naam <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="Naam" id="Naam"
                                    value="{{ old('Naam', $categorie->Naam) }}"
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                    required>
                                @error('Naam')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kleur -->
                            <div>
                                <label for="kleur_hex"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Kleur
                                </label>
                                <div class="flex space-x-2">
                                    <input type="color" name="kleur_hex" id="kleur_hex"
                                        value="{{ old('kleur_hex', $categorie->kleur_hex ?? '#3B82F6') }}"
                                        class="h-10 w-16 border border-gray-300 dark:border-gray-700 rounded-md">
                                    <input type="text" id="kleur_hex_display"
                                        value="{{ old('kleur_hex', $categorie->kleur_hex ?? '#3B82F6') }}"
                                        class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                        placeholder="#3B82F6" readonly>
                                </div>
                                @error('kleur_hex')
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
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('Opmerking', $categorie->Opmerking) }}</textarea>
                                @error('Opmerking')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end mt-6 space-x-3">
                            <a href="{{ route('categorien.show', $categorie) }}"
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
