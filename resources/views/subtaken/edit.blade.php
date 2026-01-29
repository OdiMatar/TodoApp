<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Subtaak Bewerken
            </h2>
            <a href="{{ route('subtaken.show', $subtaak) }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-1"></i>Terug
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('subtaken.update', $subtaak) }}">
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
                                    value="{{ old('Titel', $subtaak->Titel) }}"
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
                                    class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('Omschrijving', $subtaak->Omschrijving) }}</textarea>
                                @error('Omschrijving')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- IsGereed -->
                            <div>
                                <label for="IsGereed" class="flex items-center">
                                    <input type="hidden" name="IsGereed" value="0">
                                    <input type="checkbox" name="IsGereed" id="IsGereed" value="1"
                                        {{ old('IsGereed', $subtaak->IsGereed) ? 'checked' : '' }}
                                        class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-indigo-600 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Markeer als
                                        afgerond</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end mt-6 space-x-3">
                            <a href="{{ route('subtaken.show', $subtaak) }}"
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
