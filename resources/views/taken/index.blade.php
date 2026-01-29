<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Taken Overzicht
            </h2>
            <a href="{{ route('taken.create') }}" 
               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-plus mr-1"></i>Nieuwe Taak
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('taken.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Zoeken</label>
                            <input type="text" 
                                   name="search" 
                                   id="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Zoek in titel/omschrijving"
                                   class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categorie</label>
                            <select name="category" id="category" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Alle categorieën</option>
                                @foreach($categorien as $categorie)
                                    <option value="{{ $categorie->Id }}" {{ request('category') == $categorie->Id ? 'selected' : '' }}>
                                        {{ $categorie->Naam }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <select name="status" id="status" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Alle statussen</option>
                                <option value="todo" {{ request('status') === 'todo' ? 'selected' : '' }}>Te Doen</option>
                                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Bezig</option>
                                <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Voltooid</option>
                            </select>
                        </div>

                        <!-- Priority Filter -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Prioriteit</label>
                            <select name="priority" id="priority" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Alle prioriteiten</option>
                                <option value="laag" {{ request('priority') === 'laag' ? 'selected' : '' }}>Laag</option>
                                <option value="normaal" {{ request('priority') === 'normaal' ? 'selected' : '' }}>Normaal</option>
                                <option value="hoog" {{ request('priority') === 'hoog' ? 'selected' : '' }}>Hoog</option>
                            </select>
                        </div>

                        <div class="md:col-span-4 flex justify-end space-x-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-filter mr-1"></i>Filter
                            </button>
                            <a href="{{ route('taken.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                <i class="fas fa-times mr-1"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tasks List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($taken->count() > 0)
                        <div class="space-y-4">
                            @foreach($taken as $taak)
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                <a href="{{ route('taken.show', $taak) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                                    {{ $taak->Titel }}
                                                </a>
                                            </h3>
                                            @if($taak->Prioriteit === 'hoog')
                                                <i class="fas fa-exclamation-circle text-red-500 ml-2" title="Hoge prioriteit"></i>
                                            @endif
                                        </div>
                                        
                                        @if($taak->Omschrijving)
                                            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ Str::limit($taak->Omschrijving, 100) }}</p>
                                        @endif
                                        
                                        <div class="flex items-center mt-2 space-x-4 text-sm">
                                            @if($taak->categorie)
                                                <span class="flex items-center">
                                                    <span class="inline-block w-3 h-3 rounded-full mr-1" 
                                                          style="background-color: {{ $taak->categorie->kleur_hex ?? '#6B7280' }}"></span>
                                                    {{ $taak->categorie->Naam }}
                                                </span>
                                            @endif
                                            
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($taak->Status === 'todo') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                @elseif($taak->Status === 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                @endif">
                                                @if($taak->Status === 'todo') Te Doen
                                                @elseif($taak->Status === 'in_progress') Bezig
                                                @else Voltooid
                                                @endif
                                            </span>
                                            
                                            <span class="text-gray-500 dark:text-gray-400">
                                                Prioriteit: {{ ucfirst($taak->Prioriteit) }}
                                            </span>
                                            
                                            @if($taak->Einddatum)
                                                <span class="text-gray-500 dark:text-gray-400">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    {{ $taak->Einddatum->format('d-m-Y') }}
                                                </span>
                                            @endif

                                            @if($taak->subtaken->count() > 0)
                                                <span class="text-gray-500 dark:text-gray-400">
                                                    <i class="fas fa-list mr-1"></i>
                                                    {{ $taak->VoltooiingsPercentage }}% voltooid
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2">
                                        @if($taak->Status !== 'done')
                                            <form action="{{ route('taken.mark-completed', $taak) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 p-1"
                                                        title="Markeer als voltooid">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('taken.show', $taak) }}" 
                                           class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 p-1"
                                           title="Bekijk details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <a href="{{ route('taken.edit', $taak) }}" 
                                           class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-300 p-1"
                                           title="Bewerken">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('taken.destroy', $taak) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 p-1"
                                                    title="Verwijderen"
                                                    onclick="return confirm('Weet je zeker dat je deze taak wilt verwijderen?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $taken->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-tasks text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Geen taken gevonden</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                @if(request()->hasAny(['search', 'category', 'status', 'priority']))
                                    Probeer je filters aan te passen of 
                                    <a href="{{ route('taken.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">reset alle filters</a>.
                                @else
                                    Begin met het aanmaken van je eerste taak.
                                @endif
                            </p>
                            <a href="{{ route('taken.create') }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-plus mr-1"></i>Nieuwe Taak Aanmaken
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>