<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $taak->Titel }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('taken.edit', $taak) }}"
                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-1"></i>Bewerken
                </a>
                <a href="{{ route('taken.index') }}"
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
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <!-- Status -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Status
                                </label>
                                <div class="flex items-center space-x-4">
                                    @php
                                        $statusMap = [
                                            'todo' => [
                                                'icon' => 'fa-circle',
                                                'color' => 'text-gray-500',
                                                'label' => 'Te Doen',
                                            ],
                                            'in_progress' => [
                                                'icon' => 'fa-circle',
                                                'color' => 'text-blue-500',
                                                'label' => 'Bezig',
                                            ],
                                            'done' => [
                                                'icon' => 'fa-check-circle',
                                                'color' => 'text-green-500',
                                                'label' => 'Voltooid',
                                            ],
                                        ];
                                        $status = $statusMap[$taak->Status] ?? $statusMap['todo'];
                                    @endphp
                                    <i class="fas {{ $status['icon'] }} {{ $status['color'] }}"></i>
                                    <span class="text-gray-900 dark:text-gray-100 font-semibold">
                                        {{ $status['label'] }}
                                    </span>
                                </div>
                            </div>

                            <!-- Omschrijving -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Omschrijving
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                    {{ $taak->Omschrijving ?? 'Geen omschrijving' }}
                                </p>
                            </div>

                            <!-- Opmerking -->
                            @if ($taak->Opmerking)
                                <div class="mb-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Opmerking
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                        {{ $taak->Opmerking }}
                                    </p>
                                </div>
                            @endif

                            <!-- Subtaken Section -->
                            <div class="mt-8">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                        Subtaken
                                    </h3>
                                    <a href="{{ route('taken.subtaken.create', $taak) }}"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm">
                                        <i class="fas fa-plus mr-1"></i>Toevoegen
                                    </a>
                                </div>

                                @if ($taak->subtaken->count() > 0)
                                    <div class="space-y-2">
                                        @foreach ($taak->subtaken as $subtaak)
                                            <div
                                                class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                                <input type="checkbox" class="subtask-checkbox"
                                                    data-subtask-id="{{ $subtaak->Id }}"
                                                    {{ $subtaak->IsGereed ? 'checked' : '' }}>
                                                <a href="{{ route('subtaken.show', $subtaak) }}"
                                                    class="flex-1 ml-3 text-gray-900 dark:text-gray-100 hover:text-blue-600">
                                                    {{ $subtaak->Titel }}
                                                </a>
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('subtaken.edit', $subtaak) }}"
                                                        class="text-yellow-600 hover:text-yellow-800 p-1">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('subtaken.destroy', $subtaak) }}"
                                                        method="POST" style="display: inline;"
                                                        onsubmit="return confirm('Zeker verwijderen?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-800 p-1">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 dark:text-gray-400 text-center py-4">
                                        Geen subtaken. <a href="{{ route('taken.subtaken.create', $taak) }}"
                                            class="text-blue-600 hover:underline">Voeg er een toe</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <!-- Details Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Details</h3>

                            <!-- Categorie -->
                            @if ($taak->categorie)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Categorie
                                    </label>
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium"
                                        style="background-color: {{ $taak->categorie->kleur_hex ?? '#6B7280' }}20; color: {{ $taak->categorie->kleur_hex ?? '#6B7280' }};">
                                        {{ $taak->categorie->Naam }}
                                    </span>
                                </div>
                            @endif

                            <!-- Prioriteit -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Prioriteit
                                </label>
                                @php
                                    $prioriteiten = [
                                        'laag' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                        'normaal' =>
                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                        'hoog' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                    ];
                                @endphp
                                <span
                                    class="inline-block px-3 py-1 rounded-full text-sm font-medium {{ $prioriteiten[$taak->Prioriteit] ?? 'bg-gray-100' }}">
                                    {{ ucfirst($taak->Prioriteit) }}
                                </span>
                            </div>

                            <!-- Startdatum -->
                            @if ($taak->Startdatum)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Startdatum
                                    </label>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        {{ $taak->Startdatum->format('d-m-Y') }}
                                    </p>
                                </div>
                            @endif

                            <!-- Einddatum -->
                            @if ($taak->Einddatum)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Einddatum
                                    </label>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        {{ $taak->Einddatum->format('d-m-Y') }}
                                    </p>
                                </div>
                            @endif

                            <!-- Aangemaakt op -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Aangemaakt op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $taak->AangemaaktDatum->format('d-m-Y H:i') }}
                                </p>
                            </div>

                            <!-- Gewijzigd op -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Gewijzigd op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $taak->GewijzigdDatum->format('d-m-Y H:i') }}
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <form action="{{ route('taken.mark-completed', $taak) }}" method="POST"
                                    class="mb-2">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        <i class="fas fa-check mr-1"></i>Markeer als Voltooid
                                    </button>
                                </form>
                                <form action="{{ route('taken.destroy', $taak) }}" method="POST"
                                    onsubmit="return confirm('Zeker verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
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
