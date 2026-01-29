<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Subtaken van: {{ $taak->Titel }}
            </h2>
            <a href="{{ route('taken.show', $taak) }}"
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-1"></i>Terug
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($subtaken->count() > 0)
                        <div class="space-y-2">
                            @foreach ($subtaken as $subtaak)
                                <div
                                    class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                    <input type="checkbox" class="subtask-checkbox w-4 h-4"
                                        data-subtask-id="{{ $subtaak->Id }}" {{ $subtaak->IsGereed ? 'checked' : '' }}>
                                    <div class="flex-1 ml-3">
                                        <a href="{{ route('subtaken.show', $subtaak) }}"
                                            class="text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 font-medium">
                                            {{ $subtaak->Titel }}
                                        </a>
                                        @if ($subtaak->Omschrijving)
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                {{ Str::limit($subtaak->Omschrijving, 100) }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('subtaken.edit', $subtaak) }}"
                                            class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300 p-2">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('subtaken.destroy', $subtaak) }}" method="POST"
                                            style="display: inline;" onsubmit="return confirm('Zeker verwijderen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 p-2">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Geen subtaken gevonden</p>
                            <a href="{{ route('taken.subtaken.create', $taak) }}"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <i class="fas fa-plus mr-1"></i>Voeg een subtaak toe
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
