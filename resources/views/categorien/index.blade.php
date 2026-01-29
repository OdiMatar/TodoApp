<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Categorieën Overzicht
            </h2>
            <a href="{{ route('categorien.create') }}" 
               class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-plus mr-1"></i>Nieuwe Categorie
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($categorien->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($categorien as $categorie)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <span class="inline-block w-5 h-5 rounded-full mr-3" 
                                                  style="background-color: {{ $categorie->kleur_hex ?? '#6B7280' }}"></span>
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $categorie->Naam }}
                                            </h3>
                                        </div>
                                        
                                        <div class="flex items-center space-x-1">
                                            <a href="{{ route('categorien.show', $categorie) }}" 
                                               class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 p-1"
                                               title="Bekijk details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <a href="{{ route('categorien.edit', $categorie) }}" 
                                               class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-300 p-1"
                                               title="Bewerken">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    @if($categorie->Opmerking)
                                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-3">
                                            {{ Str::limit($categorie->Opmerking, 80) }}
                                        </p>
                                    @endif
                                    
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-tasks mr-1"></i>
                                            {{ $categorie->taken_count }} {{ $categorie->taken_count === 1 ? 'taak' : 'taken' }}
                                        </span>
                                        
                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                            {{ $categorie->AangemaaktDatum->format('d-m-Y') }}
                                        </span>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <a href="{{ route('categorien.show', $categorie) }}" 
                                           class="block w-full bg-blue-500 hover:bg-blue-700 text-white text-center font-bold py-2 px-4 rounded text-sm">
                                            Bekijk Taken
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $categorien->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-folder-open text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Geen categorieën gevonden</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                Begin met het aanmaken van je eerste categorie om je taken te organiseren.
                            </p>
                            <a href="{{ route('categorien.create') }}" 
                               class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-plus mr-1"></i>Nieuwe Categorie Aanmaken
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>