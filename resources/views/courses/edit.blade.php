<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Modifica Corso: {{ $course->title }}
            </h2>
            <a href="{{ route('courses.show', $course) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Torna al corso
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Titolo -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">
                                Titolo del Corso <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $course->title) }}"
                                   required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descrizione -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Descrizione
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Descrivi il contenuto e gli obiettivi del corso...">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">
                                Fornisci una descrizione chiara che aiuti gli studenti a comprendere cosa impareranno.
                            </p>
                        </div>

                        <!-- Grid per campi in linea -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Livello -->
                            <div>
                                <label for="level" class="block text-sm font-medium text-gray-700">
                                    Livello <span class="text-red-500">*</span>
                                </label>
                                <select name="level" 
                                        id="level" 
                                        required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Seleziona livello</option>
                                    <option value="beginner" {{ old('level', $course->level) == 'beginner' ? 'selected' : '' }}>
                                        Principiante
                                    </option>
                                    <option value="intermediate" {{ old('level', $course->level) == 'intermediate' ? 'selected' : '' }}>
                                        Intermedio
                                    </option>
                                    <option value="advanced" {{ old('level', $course->level) == 'advanced' ? 'selected' : '' }}>
                                        Avanzato
                                    </option>
                                </select>
                                @error('level')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Durata -->
                            <div>
                                <label for="duration_hours" class="block text-sm font-medium text-gray-700">
                                    Durata Stimata (ore)
                                </label>
                                <input type="number" 
                                       name="duration_hours" 
                                       id="duration_hours" 
                                       value="{{ old('duration_hours', $course->duration_hours) }}"
                                       min="0" 
                                       step="0.5"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="es. 2.5">
                                @error('duration_hours')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">
                                    Tempo stimato per completare il corso (facoltativo).
                                </p>
                            </div>
                        </div>

                        <!-- Stato del corso -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Stato del Corso</h3>
                            
                            <div class="flex items-center">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" 
                                       name="is_active" 
                                       id="is_active" 
                                       value="1"
                                       {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Corso attivo
                                </label>
                            </div>
                            <p class="text-sm text-gray-500">
                                Solo i corsi attivi sono visibili agli studenti e permettono nuove iscrizioni.
                            </p>
                        </div>

                        <!-- Informazioni corso esistenti -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-3">Informazioni Attuali</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Iscritti:</span>
                                    <p class="font-semibold">{{ $course->enrollments->count() }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Pacchetti SCORM:</span>
                                    <p class="font-semibold">{{ $course->scormPackages->count() }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Creato il:</span>
                                    <p class="font-semibold">{{ $course->created_at->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Ultimo aggiornamento:</span>
                                    <p class="font-semibold">{{ $course->updated_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Azioni -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <div class="flex space-x-3">
                                                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <x-lucide-save class="w-4 h-4 mr-2" />
                                    Salva Modifiche
                                </button>
                                <a href="{{ route('courses.show', $course) }}" 
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                    Annulla
                                </a>
                            </div>
                            
                            @can('delete', $course)
                                <div x-data="{ showDeleteConfirm: false }">
                                        <button type="button" 
                                                @click="showDeleteConfirm = true"
                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded flex items-center">
                                            <x-lucide-trash-2 class="w-4 h-4 mr-2" />
                                            Elimina Corso
                                        </button>                                    <!-- Conferma eliminazione -->
                                    <div x-show="showDeleteConfirm" 
                                         x-transition
                                         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
                                         @click.away="showDeleteConfirm = false">
                                        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                                            <div class="mt-3">
                                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                                                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z" />
                                                    </svg>
                                                </div>
                                                <div class="mt-2 px-7 py-3">
                                                    <h3 class="text-lg font-medium text-gray-900">Elimina Corso</h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        Sei sicuro di voler eliminare questo corso? Questa azione non può essere annullata e eliminerà:
                                                    </p>
                                                    <ul class="mt-2 text-sm text-gray-500 list-disc list-inside">
                                                        <li>Tutti i pacchetti SCORM ({{ $course->scormPackages->count() }})</li>
                                                        <li>Tutte le iscrizioni ({{ $course->enrollments->count() }})</li>
                                                        <li>Tutti i dati di tracciamento degli studenti</li>
                                                    </ul>
                                                </div>
                                                <div class="flex items-center px-4 py-3 space-x-3">
                                                    <button @click="showDeleteConfirm = false" 
                                                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                                        Annulla
                                                    </button>
                                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                                            Elimina Definitivamente
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endcan
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Help Panel -->
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 pb-12">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-medium text-blue-800 mb-2">
                <x-lucide-lightbulb class="inline-block w-4 h-4 mr-2" />
                Suggerimenti per la Modifica
            </h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• <strong>Titolo:</strong> Scegli un titolo chiaro e descrittivo che rifletta il contenuto del corso</li>
                <li>• <strong>Descrizione:</strong> Includi gli obiettivi di apprendimento e i prerequisiti</li>
                <li>• <strong>Livello:</strong> Aiuta gli studenti a scegliere il corso giusto per le loro competenze</li>
                <li>• <strong>Durata:</strong> Fornisce agli studenti un'aspettativa realistica del tempo necessario</li>
                <li>• <strong>Stato Attivo:</strong> Disattiva temporaneamente il corso se stai aggiornando i contenuti</li>
            </ul>
        </div>
    </div>
</x-app-layout>