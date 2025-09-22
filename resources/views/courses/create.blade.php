<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nuovo Corso
            </h2>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                <x-lucide-arrow-left class="w-4 h-4 mr-2" />
                Indietro
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('courses.store') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">
                                Titolo del Corso <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('title') border-red-500 @enderror" 
                                   placeholder="Inserisci il titolo del corso"
                                   required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Descrizione
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="4" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-500 @enderror" 
                                      placeholder="Descrivi brevemente il contenuto e gli obiettivi del corso">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Objectives -->
                        <div>
                            <label for="objectives" class="block text-sm font-medium text-gray-700">
                                Obiettivi di Apprendimento
                            </label>
                            <textarea name="objectives" 
                                      id="objectives" 
                                      rows="4" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('objectives') border-red-500 @enderror" 
                                      placeholder="Lista gli obiettivi di apprendimento del corso (uno per riga)">{{ old('objectives') }}</textarea>
                            @error('objectives')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="is_published" class="block text-sm font-medium text-gray-700">
                                Stato del Corso
                            </label>
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input id="draft" 
                                           name="is_published" 
                                           type="radio" 
                                           value="0" 
                                           {{ old('is_published', '0') == '0' ? 'checked' : '' }}
                                           class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                    <label for="draft" class="ml-3 block text-sm font-medium text-gray-700">
                                        Bozza
                                        <span class="text-gray-500 font-normal">(non visibile agli studenti)</span>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="published" 
                                           name="is_published" 
                                           type="radio" 
                                           value="1" 
                                           {{ old('is_published') == '1' ? 'checked' : '' }}
                                           class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                                    <label for="published" class="ml-3 block text-sm font-medium text-gray-700">
                                        Pubblicato
                                        <span class="text-gray-500 font-normal">(visibile agli studenti per l'iscrizione)</span>
                                    </label>
                                </div>
                            </div>
                            @error('is_published')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('courses.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <x-lucide-arrow-left class="w-4 h-4 mr-2" />
                                Annulla
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <x-lucide-plus class="w-4 h-4 mr-2" />
                                Crea Corso
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Card -->
            <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">
                                Suggerimenti per la creazione del corso
                            </h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Usa un titolo chiaro e descrittivo che indichi chiaramente l'argomento del corso</li>
                                    <li>Nella descrizione, spiega cosa gli studenti impareranno e i prerequisiti necessari</li>
                                    <li>Gli obiettivi di apprendimento aiutano gli studenti a capire cosa otterranno dal corso</li>
                                    <li>Salva come bozza per modificare e aggiungere contenuti prima di pubblicare</li>
                                    <li>Una volta creato, potrai caricare i pacchetti SCORM dalla pagina di dettaglio del corso</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>