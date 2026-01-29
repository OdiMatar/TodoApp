<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Dashboard - Todo Overzicht
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('taken.create') }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                    <i class="fas fa-plus mr-1"></i>Nieuwe Taak
                </a>
                <a href="{{ route('categorien.create') }}" 
                   class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                    <i class="fas fa-folder-plus mr-1"></i>Nieuwe Categorie
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Todo Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                                    <i class="fas fa-clock text-yellow-600 dark:text-yellow-300 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Te Doen</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $todoCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- In Progress Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                                    <i class="fas fa-spinner text-blue-600 dark:text-blue-300 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Bezig</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $inProgressCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                                    <i class="fas fa-check text-green-600 dark:text-green-300 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Voltooid</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $doneCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Progress -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                                    <i class="fas fa-chart-pie text-purple-600 dark:text-purple-300 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Voortgang</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                    @if(($todoCount + $inProgressCount + $doneCount) > 0)
                                        {{ round(($doneCount / ($todoCount + $inProgressCount + $doneCount)) * 100) }}%
                                    @else
                                        0%
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Recent Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <i class="fas fa-history mr-2"></i>Recente Taken
                            </h3>
                            <a href="{{ route('taken.index') }}" 
                               class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                                Alle taken →
                            </a>
                        </div>
                        
                        @if($recentTasks->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentTasks as $task)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex-1">
                                        <a href="{{ route('taken.show', $task) }}" 
                                           class="text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 font-medium">
                                            {{ $task->Titel }}
                                        </a>
                                        <div class="flex items-center mt-1">
                                            @if($task->categorie)
                                                <span class="inline-block w-3 h-3 rounded-full mr-2" 
                                                      style="background-color: {{ $task->categorie->kleur_hex ?? '#6B7280' }}"></span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400 mr-3">
                                                    {{ $task->categorie->Naam }}
                                                </span>
                                            @endif
                                            <span class="px-2 py-1 text-xs rounded-full
                                                @if($task->Status === 'todo') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                @elseif($task->Status === 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                @endif">
                                                @if($task->Status === 'todo') Te Doen
                                                @elseif($task->Status === 'in_progress') Bezig
                                                @else Voltooid
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    @if($task->Prioriteit === 'hoog')
                                        <i class="fas fa-exclamation-circle text-red-500 ml-2"></i>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400 text-center py-8">
                                <i class="fas fa-tasks text-4xl mb-2"></i><br>
                                Geen taken gevonden. <a href="{{ route('taken.create') }}" class="text-blue-600 dark:text-blue-400">Maak je eerste taak aan!</a>
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Urgent Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>Urgente Taken
                            </h3>
                            <a href="{{ route('taken.index', ['priority' => 'hoog']) }}" 
                               class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 text-sm">
                                Alle urgente taken →
                            </a>
                        </div>
                        
                        @if($urgentTasks->count() > 0)
                            <div class="space-y-3">
                                @foreach($urgentTasks as $task)
                                <div class="flex items-center justify-between p-3 bg-red-50 dark:bg-red-900/20 rounded-lg border-l-4 border-red-500">
                                    <div class="flex-1">
                                        <a href="{{ route('taken.show', $task) }}" 
                                           class="text-gray-900 dark:text-gray-100 hover:text-red-600 dark:hover:text-red-400 font-medium">
                                            {{ $task->Titel }}
                                        </a>
                                        <div class="flex items-center mt-1">
                                            @if($task->categorie)
                                                <span class="inline-block w-3 h-3 rounded-full mr-2" 
                                                      style="background-color: {{ $task->categorie->kleur_hex ?? '#6B7280' }}"></span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400 mr-3">
                                                    {{ $task->categorie->Naam }}
                                                </span>
                                            @endif
                                            @if($task->Einddatum)
                                                <span class="text-xs text-red-600 dark:text-red-400">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    {{ $task->Einddatum->format('d-m-Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        @if($task->Status !== 'done')
                                            <form action="{{ route('taken.mark-completed', $task) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 p-1"
                                                        title="Markeer als voltooid">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400 text-center py-8">
                                <i class="fas fa-smile text-4xl mb-2 text-green-500"></i><br>
                                Geen urgente taken! Goed bezig! 🎉
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Categories Overview -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    <i class="fas fa-folder mr-2"></i>Taken per Categorie
                                </h3>
                                <a href="{{ route('categorien.index') }}" 
                                   class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                                    Beheer categorieën →
                                </a>
                            </div>
                            
                            @if($tasksByCategory->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($tasksByCategory as $category)
                                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <span class="inline-block w-4 h-4 rounded-full mr-2" 
                                                  style="background-color: {{ $category->kleur_hex ?? '#6B7280' }}"></span>
                                            <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ $category->Naam }}</h4>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $category->taken_count }} {{ $category->taken_count === 1 ? 'taak' : 'taken' }}
                                            </span>
                                            <a href="{{ route('categorien.show', $category) }}" 
                                               class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                                                Bekijk →
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 dark:text-gray-400 text-center py-8">
                                    <i class="fas fa-folder-open text-4xl mb-2"></i><br>
                                    Geen categorieën gevonden. <a href="{{ route('categorien.create') }}" class="text-blue-600 dark:text-blue-400">Maak je eerste categorie aan!</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            <i class="fas fa-bolt mr-2"></i>Snelle Acties
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <a href="{{ route('taken.index', ['status' => 'todo']) }}" 
                               class="flex flex-col items-center p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg hover:bg-yellow-100 dark:hover:bg-yellow-900/30 transition-colors">
                                <i class="fas fa-list text-yellow-600 dark:text-yellow-400 text-2xl mb-2"></i>
                                <span class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Te Doen Taken</span>
                            </a>
                            
                            <a href="{{ route('taken.index', ['priority' => 'hoog']) }}" 
                               class="flex flex-col items-center p-4 bg-red-50 dark:bg-red-900/20 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors">
                                <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400 text-2xl mb-2"></i>
                                <span class="text-sm font-medium text-red-800 dark:text-red-200">Hoge Prioriteit</span>
                            </a>
                            
                            <a href="{{ route('taken.trash') }}" 
                               class="flex flex-col items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                <i class="fas fa-trash text-gray-600 dark:text-gray-400 text-2xl mb-2"></i>
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-200">Prullenbak</span>
                            </a>
                            
                            <a href="{{ route('taken.index', ['status' => 'done']) }}" 
                               class="flex flex-col items-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition-colors">
                                <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-2xl mb-2"></i>
                                <span class="text-sm font-medium text-green-800 dark:text-green-200">Voltooide Taken</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
