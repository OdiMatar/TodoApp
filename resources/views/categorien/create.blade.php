<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Nieuwe Categorie Aanmaken
            </h2>
            <a href="{{ route('categorien.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-1"></i>Terug naar Categorieën
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('categorien.store') }}">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Naam -->
                            <div>
                                <label for="Naam" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Naam <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="Naam" 
                                       id="Naam" 
                                       value="{{ old('Naam') }}"
                                       class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                       placeholder="Bijv. Werk, Privé, Studie" 
                                       required>
                                @error('Naam')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kleur -->
                            <div>
                                <label for="kleur_hex" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Kleur
                                </label>
                                <div class="flex space-x-2">
                                    <input type="color" 
                                           name="kleur_hex" 
                                           id="kleur_hex" 
                                           value="{{ old('kleur_hex', '#3B82F6') }}"
                                           class="h-10 w-16 border border-gray-300 dark:border-gray-700 rounded-md">
                                    <input type="text" 
                                           id="kleur_hex_display" 
                                           value="{{ old('kleur_hex', '#3B82F6') }}"
                                           class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                           placeholder="#3B82F6"
                                           readonly>
                                </div>
                                @error('kleur_hex')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Opmerking -->
                            <div class="md:col-span-2">
                                <label for="Opmerking" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Opmerking
                                </label>
                                <textarea name="Opmerking" 
                                          id="Opmerking" 
                                          rows="3" 
                                          class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                          placeholder="Optionele opmerking over deze categorie">{{ old('Opmerking') }}</textarea>
                                @error('Opmerking')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end mt-6 space-x-3">
                            <a href="{{ route('categorien.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Annuleren
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-save mr-1"></i>Categorie Aanmaken
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sync color picker with text input
        const colorPicker = document.getElementById('kleur_hex');
        const colorDisplay = document.getElementById('kleur_hex_display');
        
        colorPicker.addEventListener('change', function() {
            colorDisplay.value = this.value.toUpperCase();
        });
    </script>
</x-app-layout>