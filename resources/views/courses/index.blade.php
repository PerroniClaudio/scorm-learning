<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                @if(auth()->user()->hasRole('admin'))
                    Tutti i Corsi
                @elseif(auth()->user()->hasRole('instructor'))
                    I Miei Corsi
                @else
                    Corsi Disponibili
                @endif
            </h2>
            @can('create', App\Models\Course::class)
                <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    <x-lucide-plus class="w-4 h-4 mr-2" />
                    Nuovo Corso
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filters and Search -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="{{ route('courses.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cerca corsi</label>
                            <input type="text" 
                                   id="search"
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Titolo o descrizione..." 
                                   class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Status Filter -->
                        @if(auth()->user()->hasAnyRole(['admin', 'instructor']))
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Stato</label>
                                <select name="status" id="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Tutti</option>
                                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Pubblicati</option>
                                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Bozze</option>
                                </select>
                            </div>
                        @endif

                        <!-- Sort -->
                        <div>
                            <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Ordina per</label>
                            <select name="sort" id="sort" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Più recenti</option>
                                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Più vecchi</option>
                                <option value="title" {{ request('sort') === 'title' ? 'selected' : '' }}>Titolo A-Z</option>
                                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Più popolari</option>
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                <x-lucide-search class="w-4 h-4 mr-2" />
                                Cerca
                            </button>
                            
                            @if(request()->hasAny(['search', 'status', 'sort']))
                                <a href="{{ route('courses.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                    Pulisci
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Courses Grid -->
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($courses as $course)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow">
                            <!-- Course Image/Placeholder -->
                            <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                <div class="text-center text-white">
                                    <svg class="w-16 h-16 mx-auto mb-2 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm1 2a1 1 0 000 2h6a1 1 0 100-2H7zm6 7a1 1 0 011 1v3a1 1 0 11-2 0v-3a1 1 0 011-1zm-3 3a1 1 0 100 2 1 1 0 000-2zm-4-1a1 1 0 011-1h.01a1 1 0 110 2H7a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <p class="text-sm font-semibold">{{ strtoupper(substr($course->title, 0, 3)) }}</p>
                                </div>
                            </div>

                            <div class="p-6">
                                <!-- Course Title -->
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-lg font-semibold text-gray-900 line-clamp-2">{{ $course->title }}</h3>
                                    @if($course->is_published)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-2">
                                            Pubblicato
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2">
                                            Bozza
                                        </span>
                                    @endif
                                </div>

                                <!-- Course Description -->
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    {{ Str::limit($course->description, 120) }}
                                </p>

                                <!-- Course Stats -->
                                <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                            </svg>
                                            <span>{{ $course->enrollments_count ?? 0 }} iscritti</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span>{{ $course->scorm_packages_count ?? 0 }} SCORM</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- User's Progress (for students) -->
                                @if(auth()->user()->hasRole('student'))
                                    @php
                                        $enrollment = $course->enrollments->where('user_id', auth()->id())->first();
                                    @endphp
                                    @if($enrollment)
                                        <div class="mb-4">
                                            <div class="flex justify-between text-sm mb-1">
                                                <span class="text-gray-600">Progresso</span>
                                                <span class="font-medium">{{ $enrollment->progress }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $enrollment->progress }}%"></div>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                                                    @if($enrollment->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($enrollment->status === 'in_progress') bg-yellow-100 text-yellow-800
                                                    @elseif($enrollment->status === 'started') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif
                                                ">
                                                    @switch($enrollment->status)
                                                        @case('completed') Completato @break
                                                        @case('in_progress') In Corso @break
                                                        @case('started') Iniziato @break
                                                        @default Iscritto @break
                                                    @endswitch
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                @endif

                                <!-- Course Actions -->
                                <div class="flex space-x-2">
                                    @if(auth()->user()->hasRole('student'))
                                        @if($enrollment)
                                            <a href="{{ route('courses.show', $course) }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                                @if($enrollment->status === 'completed')
                                                    Rivedi
                                                @else
                                                    Continua
                                                @endif
                                            </a>
                                            @if($course->scorm_packages->count() > 0)
                                                <a href="{{ route('courses.scorm.launch', [$course, $course->scorm_packages->first()]) }}" 
                                                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </a>
                                            @endif
                                        @else
                                            @if($course->is_published)
                                                <form method="POST" action="{{ route('courses.enroll', $course) }}" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                                        Iscriviti
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                                Dettagli
                                            </a>
                                        @endif
                                    @else
                                        <!-- For Admins and Instructors -->
                                        <a href="{{ route('courses.show', $course) }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                            Visualizza
                                        </a>
                                        @can('update', $course)
                                            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                                </svg>
                                            </a>
                                        @endcan
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($courses->hasPages())
                    <div class="flex justify-center">
                        {{ $courses->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center py-16">
                        <svg class="w-24 h-24 mx-auto text-gray-400 mb-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm1 2a1 1 0 000 2h6a1 1 0 100-2H7zm6 7a1 1 0 011 1v3a1 1 0 11-2 0v-3a1 1 0 011-1zm-3 3a1 1 0 100 2 1 1 0 000-2zm-4-1a1 1 0 011-1h.01a1 1 0 110 2H7a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        
                        @if(request()->hasAny(['search', 'status', 'sort']))
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Nessun corso trovato</h2>
                            <p class="text-gray-600 mb-6">
                                Non ci sono corsi che corrispondono ai filtri selezionati.
                            </p>
                            <div class="flex gap-4 justify-center">
                                <a href="{{ route('courses.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Rimuovi Filtri
                                </a>
                                @can('create', App\Models\Course::class)
                                    <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                        Crea Nuovo Corso
                                    </a>
                                @endcan
                            </div>
                        @else
                            @if(auth()->user()->hasRole('student'))
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">Nessun corso disponibile</h2>
                                <p class="text-gray-600 mb-6">
                                    Al momento non ci sono corsi pubblicati. Torna più tardi per vedere i nuovi contenuti!
                                </p>
                            @else
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">Nessun corso creato</h2>
                                <p class="text-gray-600 mb-6">
                                    @if(auth()->user()->hasRole('admin'))
                                        Non ci sono ancora corsi sulla piattaforma.
                                    @else
                                        Non hai ancora creato nessun corso.
                                    @endif
                                </p>
                                @can('create', App\Models\Course::class)
                                    <a href="{{ route('courses.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        Crea il Primo Corso
                                    </a>
                                @endcan
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>