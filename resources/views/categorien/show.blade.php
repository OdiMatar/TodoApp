<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $categorie->Naam }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('categorien.edit', $categorie) }}"
                    class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-edit mr-1"></i>Bewerken
                </a>
                <a href="{{ route('categorien.index') }}"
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
                            <!-- Kleur -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Kleur
                                </label>
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 rounded-lg border-2 border-gray-300 dark:border-gray-600"
                                        style="background-color: {{ $categorie->kleur_hex ?? '#6B7280' }};">
                                    </div>
                                    <div>
                                        <p class="text-gray-900 dark:text-gray-100 font-mono">
                                            {{ $categorie->kleur_hex ?? '#6B7280' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Opmerking -->
                            @if ($categorie->Opmerking)
                                <div class="mb-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Opmerking
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">
                                        {{ $categorie->Opmerking }}
                                    </p>
                                </div>
                            @endif

                            <!-- Taken in deze categorie -->
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                                    Taken in deze categorie
                                </h3>

                                @php
                                    $takenInCategorie = \App\Models\Taak::where('CategorieId', $categorie->Id)
                                        ->where('UserId', auth()->id())
                                        ->active()
                                        ->get();
                                @endphp

                                @if ($takenInCategorie->count() > 0)
                                    <div class="space-y-2">
                                        @foreach ($takenInCategorie as $taak)
                                            <a href="{{ route('taken.show', $taak) }}"
                                                class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                                <i class="fas fa-tasks mr-3 text-gray-600 dark:text-gray-400"></i>
                                                <div class="flex-1">
                                                    <p class="text-gray-900 dark:text-gray-100 font-medium">
                                                        {{ $taak->Titel }}</p>
                                                    @if ($taak->Omschrijving)
                                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                                            {{ Str::limit($taak->Omschrijving, 60) }}
                                                        </p>
                                                    @endif
                                                </div>
                                                <span class="text-sm px-2 py-1 rounded"
                                                    style="background-color: {{ $categorie->kleur_hex ?? '#6B7280' }}20; color: {{ $categorie->kleur_hex ?? '#6B7280' }};">
                                                    {{ ucfirst($taak->Status) }}
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 dark:text-gray-400 text-center py-4">
                                        Geen taken in deze categorie
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Details</h3>

                            <!-- Aantal taken -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Aantal taken
                                </label>
                                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                    {{ $takenInCategorie->count() }}
                                </p>
                            </div>

                            <!-- Aangemaakt op -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Aangemaakt op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $categorie->AangemaaktDatum?->format('d-m-Y H:i') ?? 'Onbekend' }}
                                </p>
                            </div>

                            <!-- Gewijzigd op -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Gewijzigd op
                                </label>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    {{ $categorie->GewijzigdDatum?->format('d-m-Y H:i') ?? 'Onbekend' }}
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <form action="{{ route('categorien.destroy', $categorie) }}" method="POST"
                                    onsubmit="return confirm('Zeker verwijderen? Dit verwijdert ook alle bijbehorende taken!');">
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
