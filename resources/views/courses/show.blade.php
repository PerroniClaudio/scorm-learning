<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $course->title }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('courses.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    ← Indietro
                </a>
                @can('update', $course)
                    <a href="{{ route('courses.edit', $course) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Modifica
                    </a>
                @endcan
                @can('delete', $course)
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline" onsubmit="return confirm('Sei sicuro di voler eliminare questo corso?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Elimina
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Status e informazioni corso -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $course->is_active ? 'Attivo' : 'Non attivo' }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $course->level === 'beginner' ? 'bg-green-100 text-green-800' : 
                               ($course->level === 'intermediate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($course->level) }}
                        </span>
                        @if($course->duration_hours)
                            <span class="text-sm text-gray-500">{{ $course->duration_hours }} ore</span>
                        @endif
                    </div>
                    
                    @if($course->description)
                        <div class="mb-4">
                            <h3 class="text-lg font-semibold mb-2">Descrizione</h3>
                            <p class="text-gray-700">{{ $course->description }}</p>
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">{{ $enrollments->count() }}</div>
                            <div class="text-sm text-blue-600">Iscritti</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-green-600">{{ $completedEnrollments }}</div>
                            <div class="text-sm text-green-600">Completati</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600">{{ $course->scormPackages->count() }}</div>
                            <div class="text-sm text-purple-600">Pacchetti SCORM</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-yellow-600">
                                @php
                                    $total = $enrollments->count();
                                    $completed = $completedEnrollments;
                                    $rate = $total > 0 ? round(($completed / $total) * 100) : 0;
                                @endphp
                                {{ $rate }}%
                            </div>
                            <div class="text-sm text-yellow-600">Tasso completamento</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Pacchetti SCORM -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Pacchetti SCORM ({{ $course->scormPackages->count() }})</h3>
                                @can('update', $course)
                                    <div x-data="{ showUpload: false }">
                                        <button @click="showUpload = !showUpload" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                            + Carica SCORM
                                        </button>
                                        
                                        <!-- Form upload SCORM -->
                                        <div x-show="showUpload" x-transition class="mt-4 p-4 bg-gray-50 rounded-lg">
                                            <form action="{{ route('courses.scorm.upload', $course) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="mb-4">
                                                    <label for="scorm_file" class="block text-sm font-medium text-gray-700">File SCORM (ZIP)</label>
                                                    <input type="file" name="scorm_file" id="scorm_file" accept=".zip" 
                                                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="title" class="block text-sm font-medium text-gray-700">Titolo (opzionale)</label>
                                                    <input type="text" name="title" id="title" placeholder="Sarà estratto dal manifest se non specificato" 
                                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                                </div>
                                                <div class="mb-4">
                                                    <label for="description" class="block text-sm font-medium text-gray-700">Descrizione (opzionale)</label>
                                                    <textarea name="description" id="description" rows="3" placeholder="Descrizione del contenuto SCORM" 
                                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button type="button" @click="showUpload = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                                        Annulla
                                                    </button>
                                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                        Carica
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endcan
                            </div>

                            @if($course->scormPackages->count() > 0)
                                <div class="space-y-4">
                                    @foreach($course->scormPackages as $package)
                                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h4 class="font-semibold">{{ $package->title }}</h4>
                                                    @if($package->description)
                                                        <p class="text-sm text-gray-600 mt-1">{{ $package->description }}</p>
                                                    @endif
                                                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                                                        <span>{{ $package->created_at->format('d/m/Y') }}</span>
                                                        <span>Versione {{ $package->version }}</span>
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                            {{ $package->status === 'ready' ? 'bg-green-100 text-green-800' : 
                                                               ($package->status === 'processing' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                            {{ $package->status === 'ready' ? 'Pronto' : ($package->status === 'processing' ? 'Elaborazione' : 'Errore') }}
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex gap-2">
                                                    @if($package->status === 'ready')
                                                        @if($userEnrollment)
                                                            <a href="{{ route('courses.scorm.launch', [$course, $package]) }}" 
                                                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                                Avvia
                                                            </a>
                                                        @else
                                                            <span class="text-xs text-gray-500 py-2">
                                                                Iscriviti per accedere
                                                            </span>
                                                        @endif
                                                    @endif
                                                    
                                                    @can('update', $course)
                                                        <form method="POST" action="{{ route('courses.scorm.destroy', [$course, $package]) }}" class="inline" onsubmit="return confirm('Sei sicuro di voler eliminare questo pacchetto SCORM?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-3 rounded text-sm flex items-center">
                                                                <x-lucide-x class="w-4 h-4" />
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p>Nessun pacchetto SCORM caricato</p>
                                    @can('update', $course)
                                        <p class="text-sm mt-2">Carica il primo pacchetto SCORM per iniziare</p>
                                    @endcan
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Progressi utente (per studenti) -->
                    @if(auth()->user()->hasRole('student') && $userEnrollment)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <h3 class="text-lg font-semibold mb-4">I Tuoi Progressi</h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <div class="flex justify-between text-sm mb-2">
                                            <span>Progresso Complessivo</span>
                                            <span>{{ $userEnrollment->progress ?? 0 }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $userEnrollment->progress ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-500">Data Iscrizione:</span>
                                            <p class="font-semibold">{{ $userEnrollment->created_at->format('d/m/Y') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Ultimo Accesso:</span>
                                            <p class="font-semibold">
                                                @if($userEnrollment->last_accessed_at)
                                                    {{ $userEnrollment->last_accessed_at->diffForHumans() }}
                                                @else
                                                    Mai
                                                @endif
                                            </p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Stato:</span>
                                            <p class="font-semibold">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    {{ $userEnrollment->completed_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ $userEnrollment->completed_at ? 'Completato' : 'In corso' }}
                                                </span>
                                            </p>
                                        </div>
                                        @if($userEnrollment->completed_at)
                                            <div>
                                                <span class="text-gray-500">Completato:</span>
                                                <p class="font-semibold">{{ $userEnrollment->completed_at->format('d/m/Y') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Azioni corso -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">Azioni</h3>
                            
                            @if(auth()->user()->hasRole('student'))
                                @if($userEnrollment)
                                    @if($course->scormPackages->count() > 0)
                                        <a href="{{ route('courses.scorm.launch', [$course, $course->scormPackages->first()]) }}" 
                                           class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded mb-3 flex items-center justify-center">
                                            <x-lucide-play class="w-5 h-5 mr-2" />
                                            Inizia/Continua Corso
                                        </a>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('courses.unenroll', $course) }}" onsubmit="return confirm('Sei sicuro di voler annullare l\'iscrizione? Perderai tutti i progressi.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="block w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-center">
                                            Annulla Iscrizione
                                        </button>
                                    </form>
                                @else
                                    @if($course->is_active)
                                        <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                            @csrf
                                            <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded flex items-center justify-center">
                                                <x-lucide-book-open class="w-5 h-5 mr-2" />
                                                Iscriviti al Corso
                                            </button>
                                        </form>
                                    @else
                                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded flex items-center">
                                            <x-lucide-alert-triangle class="w-5 h-5 mr-2" />
                                            Corso non ancora attivo
                                        </div>
                                    @endif
                                @endif
                            @else
                                <!-- Per Admin e Instructors -->
                                @can('update', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded mb-3 flex items-center justify-center">
                                        <x-lucide-edit class="w-5 h-5 mr-2" />
                                        Modifica Corso
                                    </a>
                                @endcan
                                
                                @if($course->scormPackages->count() > 0)
                                    <a href="{{ route('courses.scorm.launch', [$course, $course->scormPackages->first()]) }}" 
                                       class="w-full bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mb-3 flex items-center justify-center">
                                        <x-lucide-eye class="w-5 h-5 mr-2" />
                                        Anteprima SCORM
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Informazioni aggiuntive corso -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">Informazioni</h3>
                            <dl class="space-y-2 text-sm">
                                <div>
                                    <dt class="text-gray-500">Creato il</dt>
                                    <dd class="font-semibold">{{ $course->created_at->format('d/m/Y H:i') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500">Ultimo aggiornamento</dt>
                                    <dd class="font-semibold">{{ $course->updated_at->format('d/m/Y H:i') }}</dd>
                                </div>
                                @if($course->created_by)
                                    <div>
                                        <dt class="text-gray-500">Creato da</dt>
                                        <dd class="font-semibold">{{ $course->creator->name ?? 'Sconosciuto' }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Attività recente (per admin/instructor) -->
                    @if(auth()->user()->hasAnyRole(['admin', 'instructor']))
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <h3 class="text-lg font-semibold mb-4">Attività Recente</h3>
                                <div class="space-y-3">
                                    @forelse($enrollments->take(5) as $enrollment)
                                        <div class="flex items-center gap-3 p-2 border border-gray-200 rounded">
                                            <div class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-xs font-bold">
                                                {{ strtoupper(substr($enrollment->user->name, 0, 1)) }}
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-sm font-semibold">{{ $enrollment->user->name }}</p>
                                                <p class="text-xs text-gray-500">
                                                    Iscritto {{ $enrollment->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-xs text-gray-500">{{ $enrollment->progress ?? 0 }}%</div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-sm text-gray-500 text-center py-4">
                                            Nessuna attività recente
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>