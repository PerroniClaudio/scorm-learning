<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <x-lucide-shield class="inline-block w-5 h-5 mr-2" /> Pannello Amministrativo
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistiche generali -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <x-lucide-users class="w-4 h-4 text-white" />
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Utenti Totali</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_users'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                    <x-lucide-book class="w-4 h-4 text-white" />
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Corsi Totali</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_courses'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                    <x-lucide-check-circle class="w-4 h-4 text-white" />
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Corsi Attivi</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['active_courses'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                                    <x-lucide-graduation-cap class="w-4 h-4 text-white" />
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Iscrizioni Totali</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_enrollments'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Azioni amministrative -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">
                            <x-lucide-settings class="inline-block w-5 h-5 mr-2" />
                            Azioni Amministrative
                        </h3>
                        <div class="space-y-3">
                            <a href="{{ route('admin.users.index') }}" 
                               class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded flex items-center justify-center">
                                <x-lucide-users class="w-4 h-4 mr-2" />
                                Gestisci Utenti
                            </a>
                            <a href="{{ route('courses.index') }}" 
                               class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded flex items-center justify-center">
                                <x-lucide-book class="w-4 h-4 mr-2" />
                                Gestisci Corsi
                            </a>
                            <a href="{{ route('courses.create') }}" 
                               class="w-full bg-purple-500 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded flex items-center justify-center">
                                <x-lucide-plus class="w-4 h-4 mr-2" />
                                Crea Nuovo Corso
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Utenti recenti -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">
                            <x-lucide-users class="inline-block w-5 h-5 mr-2" />
                            Utenti Recenti
                        </h3>
                        <div class="space-y-3">
                            @forelse($stats['recent_users'] as $user)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                    <div class="flex items-center">
                                        <div class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-xs font-bold mr-3">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                                        @if($user->roles->count() > 0)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $user->roles->first()->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Nessun utente registrato</p>
                            @endforelse
                        </div>
                        @if($stats['recent_users']->count() > 0)
                            <div class="mt-4 text-center">
                                <a href="{{ route('admin.users.index') }}" class="text-blue-500 hover:text-blue-700">
                                    Vedi tutti gli utenti →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Corsi recenti -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">
                            <x-lucide-book class="inline-block w-5 h-5 mr-2" />
                            Corsi Recenti
                        </h3>
                        <div class="space-y-3">
                            @forelse($stats['recent_courses'] as $course)
                                <div class="p-3 bg-gray-50 rounded">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <p class="font-semibold">{{ $course->title }}</p>
                                            <p class="text-sm text-gray-500 mt-1">
                                                Creato da {{ $course->creator->name ?? 'Sconosciuto' }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">{{ $course->created_at->diffForHumans() }}</p>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $course->is_active ? 'Attivo' : 'Non attivo' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Nessun corso creato</p>
                            @endforelse
                        </div>
                        @if($stats['recent_courses']->count() > 0)
                            <div class="mt-4 text-center">
                                <a href="{{ route('courses.index') }}" class="text-blue-500 hover:text-blue-700">
                                    Vedi tutti i corsi →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Iscrizioni recenti -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">
                            <x-lucide-graduation-cap class="inline-block w-5 h-5 mr-2" />
                            Iscrizioni Recenti
                        </h3>
                        <div class="space-y-3">
                            @forelse($stats['recent_enrollments'] as $enrollment)
                                <div class="p-3 bg-gray-50 rounded">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-semibold text-sm">{{ $enrollment->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $enrollment->course->title }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-gray-500">{{ $enrollment->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Nessuna iscrizione</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>