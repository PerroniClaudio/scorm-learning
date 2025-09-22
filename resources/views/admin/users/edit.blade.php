<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <x-lucide-edit class="inline-block w-5 h-5 mr-2" />
                Modifica Utente: {{ $user->name }}
            </h2>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Lista Utenti
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Messaggi di successo/errore -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Informazioni utente -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nome -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Nome <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name', $user->name) }}"
                                       required
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="{{ old('email', $user->email) }}"
                                       required
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Ruoli -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Ruoli Utente
                            </label>
                            <div class="space-y-2">
                                @foreach($roles as $role)
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                               name="roles[]" 
                                               id="role_{{ $role->id }}" 
                                               value="{{ $role->name }}"
                                               {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="role_{{ $role->id }}" class="ml-2 block text-sm text-gray-900">
                                            <span class="font-medium">{{ ucfirst($role->name) }}</span>
                                            <span class="text-gray-500">
                                                @switch($role->name)
                                                    @case('admin')
                                                        - Accesso completo al sistema, gestione utenti e configurazioni
                                                        @break
                                                    @case('instructor')
                                                        - Può creare e gestire corsi, visualizzare progressi studenti
                                                        @break
                                                    @case('student')
                                                        - Può iscriversi ai corsi e accedere ai contenuti
                                                        @break
                                                    @default
                                                        - {{ $role->description ?? 'Ruolo personalizzato' }}
                                                @endswitch
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('roles')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <x-lucide-alert-triangle class="h-5 w-5 text-yellow-400" />
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-yellow-700">
                                            Attenzione: Modificare i ruoli di un utente può cambiare significativamente le sue autorizzazioni nel sistema.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informazioni account -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-3">
                                <x-lucide-bar-chart class="inline-block w-5 h-5 mr-2" />
                                Informazioni Account
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Registrato il:</span>
                                    <p class="font-semibold">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Ultimo aggiornamento:</span>
                                    <p class="font-semibold">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Email verificata:</span>
                                    <p class="font-semibold">
                                        @if($user->email_verified_at)
                                            <span class="text-green-600 flex items-center">
                                                <x-lucide-check class="w-4 h-4 mr-1" />
                                                Sì
                                            </span>
                                        @else
                                            <span class="text-red-600 flex items-center">
                                                <x-lucide-x class="w-4 h-4 mr-1" />
                                                No
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <span class="text-gray-500">Ultimo accesso:</span>
                                    <p class="font-semibold">
                                        @if($user->last_login_at)
                                            {{ $user->last_login_at->diffForHumans() }}
                                        @else
                                            Mai
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiche utente -->
                        @php
                            $enrollments = $user->enrollments()->with('course')->get();
                            $completedCourses = $enrollments->where('completed_at', '!=', null)->count();
                            $createdCourses = $user->createdCourses()->count();
                        @endphp
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-3">
                                <x-lucide-trending-up class="inline-block w-5 h-5 mr-2" />
                                Statistiche Attività
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $enrollments->count() }}</div>
                                    <div class="text-sm text-gray-600">Corsi iscritti</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ $completedCourses }}</div>
                                    <div class="text-sm text-gray-600">Corsi completati</div>
                                </div>
                                @if($user->hasRole('instructor') || $user->hasRole('admin'))
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-purple-600">{{ $createdCourses }}</div>
                                        <div class="text-sm text-gray-600">Corsi creati</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Azioni -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <div class="flex space-x-3">
                                <button type="submit" 
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded flex items-center">
                                    <x-lucide-save class="w-4 h-4 mr-2" />
                                    Salva Modifiche
                                </button>
                                <a href="{{ route('admin.users.index') }}" 
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                    Annulla
                                </a>
                            </div>
                            
                            @if($user->id !== auth()->user()->id)
                                <div x-data="{ showDeleteConfirm: false }">
                                    <button type="button" 
                                            @click="showDeleteConfirm = true"
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded flex items-center">
                                        <x-lucide-trash-2 class="w-4 h-4 mr-2" />
                                        Elimina Utente
                                    </button>
                                    
                                    <!-- Conferma eliminazione -->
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
                                                    <h3 class="text-lg font-medium text-gray-900">Elimina Utente</h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        Sei sicuro di voler eliminare l'utente <strong>{{ $user->name }}</strong>? 
                                                        Questa azione non può essere annullata e eliminerà:
                                                    </p>
                                                    <ul class="mt-2 text-sm text-gray-500 list-disc list-inside">
                                                        <li>Il profilo utente e tutti i dati associati</li>
                                                        <li>Tutte le iscrizioni ai corsi ({{ $enrollments->count() }})</li>
                                                        @if($createdCourses > 0)
                                                            <li>I corsi creati verranno mantenuti ma senza autore</li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <div class="flex items-center px-4 py-3 space-x-3">
                                                    <button @click="showDeleteConfirm = false" 
                                                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                                        Annulla
                                                    </button>
                                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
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
                            @else
                                <p class="text-gray-500 text-sm">Non puoi eliminare il tuo account da qui</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>