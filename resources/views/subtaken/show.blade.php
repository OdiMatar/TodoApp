<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $subtaak->Titel }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('subtaken.edit', $subtaak) }}"
                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-1"></i>Bewerken
                </a>
                <a href="{{ route('taken.show', $subtaak->taak) }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-1"></i>Terug
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <!-- Status -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Status
                                </label>
                                <div class="flex items-center space-x-4">
                                    @if ($subtaak->IsGereed)
                                        <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                                        <span class="text-gray-900 dark:text-gray-100 font-semibold">
                                            Afgerond
                                        </span>
                                    @else
                                        <i class="fas fa-circle text-gray-500 text-2xl"></i>
                                        <span class="text-gray-900 dark:text-gray-100 font-semibold">
                                            In Progress
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Omschrijving -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Omschrijving
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                    {{ $subtaak->Omschrijving ?? 'Geen omschrijving' }}
                                </p>
                            </div>

                            <!-- Taak Info -->
                            <div
                                class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg border border-blue-200 dark:border-blue-700">
                                <label class="block text-sm font-medium text-blue-800 dark:text-blue-300 mb-1">
                                    Onderdeel van taak
                                </label>
                                <a href="{{ route('taken.show', $subtaak->taak) }}"
                                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-semibold">
                                    {{ $subtaak->taak->Titel }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Details</h3>

                            <!-- Aangemaakt op -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Aangemaakt op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $subtaak->AangemaaktDatum->format('d-m-Y H:i') }}
                                </p>
                            </div>

                            <!-- Gewijzigd op -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Gewijzigd op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $subtaak->GewijzigdDatum->format('d-m-Y H:i') }}
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <form action="{{ route('subtaken.toggle-completed', $subtaak) }}" method="POST"
                                    class="mb-2">
                                    @csrf
                                    <button type="submit"
                                        class="w-full {{ $subtaak->IsGereed ? 'bg-gray-500 hover:bg-gray-700' : 'bg-green-500 hover:bg-green-700' }} text-white font-bold py-2 px-4 rounded transition-colors">
                                        <i class="fas {{ $subtaak->IsGereed ? 'fa-undo' : 'fa-check' }} mr-1"></i>
                                        {{ $subtaak->IsGereed ? 'Markeeer als onafgerond' : 'Markeer als afgerond' }}
                                    </button>
                                </form>
                                <form action="{{ route('subtaken.destroy', $subtaak) }}" method="POST"
                                    onsubmit="return confirm('Zeker verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                        <i class="fas fa-trash mr-1"></i>Verwijderen
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
