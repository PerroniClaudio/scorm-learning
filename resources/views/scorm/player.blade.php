<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $scormPackage->title }} - {{ config('app.name', 'SCORM Learning') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Assicura che l'iframe SCORM occupi tutta l'altezza disponibile */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        #scormPlayer {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        #scormPlayer main {
            flex: 1;
            min-height: 0; /* Importante per flexbox */
        }
        
        #scormFrame {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }
        
        /* Nascondi eventuali elementi di navigazione del contenuto SCORM */
        #scormFrame::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: transparent;
            pointer-events: none;
            z-index: 5;
        }
        
        /* Forza altezza piena anche in fullscreen */
        #scormPlayer:fullscreen {
            height: 100vh;
        }
        
        #scormPlayer:-webkit-full-screen {
            height: 100vh;
        }
        
        #scormPlayer:-moz-full-screen {
            height: 100vh;
        }
        
        /* Stili per i pulsanti all'interno del contenuto SCORM */
        /* NOTA: Questi stili potrebbero non funzionare se l'iframe ha origini diverse (CORS) */
        #scormFrame {
            /* Prova a iniettare stili nel contenuto iframe quando possibile */
        }
    </style>
    
    <!-- CSS per iniettare negli iframe SCORM (quando possibile) -->
    <style id="scormCustomStyles" type="text/css">
        /* Stili personalizzati per pulsanti SCORM */
        button, 
        input[type="button"], 
        input[type="submit"], 
        input[type="reset"],
        .button,
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
            border-radius: 8px !important;
            color: white !important;
            padding: 10px 20px !important;
            font-family: 'Figtree', -apple-system, BlinkMacSystemFont, sans-serif !important;
            font-weight: 500 !important;
            font-size: 14px !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            text-decoration: none !important;
            display: inline-block !important;
            margin: 4px !important;
        }
        
        button:hover, 
        input[type="button"]:hover, 
        input[type="submit"]:hover, 
        input[type="reset"]:hover,
        .button:hover,
        .btn:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
        }
        
        button:active, 
        input[type="button"]:active, 
        input[type="submit"]:active, 
        input[type="reset"]:active,
        .button:active,
        .btn:active {
            transform: translateY(0px) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
        }
        
        /* Stili per pulsanti specifici */
        button[onclick*="next"], 
        button[onclick*="Next"],
        .next-button,
        .btn-next {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        }
        
        button[onclick*="previous"], 
        button[onclick*="Previous"],
        button[onclick*="back"],
        button[onclick*="Back"],
        .previous-button,
        .back-button,
        .btn-back {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%) !important;
        }
        
        button[onclick*="submit"], 
        button[onclick*="Submit"],
        .submit-button,
        .btn-submit {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
        }
        
        /* Migliora anche i form e input */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            border: 2px solid #e5e7eb !important;
            border-radius: 6px !important;
            padding: 8px 12px !important;
            font-family: 'Figtree', -apple-system, BlinkMacSystemFont, sans-serif !important;
            transition: border-color 0.3s ease !important;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        textarea:focus,
        select:focus {
            border-color: #667eea !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
        }
    </style>
</head>
<body class="font-sans antialiased overflow-hidden">
    <div class="bg-gray-900 flex flex-col" id="scormPlayer">
        <!-- Header compatto con stile coerente -->
        <header class="bg-white shadow-sm border-b border-gray-200 flex-shrink-0">
            <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-12">
                    <!-- Titolo del contenuto -->
                    <div class="flex items-center min-w-0 flex-1">
                        <h1 class="text-sm font-semibold text-gray-900 truncate" 
                            title="{{ $scormPackage->title }} - {{ $course->title }}">
                            {{ $scormPackage->title }} - {{ $course->title }}
                        </h1>
                    </div>
                    
                    <!-- Controlli player -->
                    <div class="flex items-center space-x-2">
                        <button type="button" 
                                onclick="toggleFullscreen()" 
                                class="inline-flex items-center p-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                title="Schermo intero">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M1.5 1a.5.5 0 0 0-.5.5v4a.5.5 0 0 1-1 0v-4A1.5 1.5 0 0 1 1.5 0h4a.5.5 0 0 1 0 1h-4zM10 .5a.5.5 0 0 1 .5-.5h4A1.5 1.5 0 0 1 16 1.5v4a.5.5 0 0 1-1 0v-4a.5.5 0 0 0-.5-.5h-4a.5.5 0 0 1-.5-.5zM.5 10a.5.5 0 0 1 .5.5v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 0 14.5v-4a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v4a1.5 1.5 0 0 1-1.5 1.5h-4a.5.5 0 0 1 0-1h4a.5.5 0 0 0 .5-.5v-4a.5.5 0 0 1 .5-.5z"/>
                            </svg>
                        </button>
                        
                        <button type="button" 
                                onclick="reloadContent()" 
                                class="inline-flex items-center p-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                title="Ricarica contenuto">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                            </svg>
                        </button>
                        
                        <a href="{{ route('courses.show', $course) }}" 
                           class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                           title="Esci dal player">
                            Esci
                        </a>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Contenuto SCORM -->
        <main class="flex-1 relative bg-gray-50">
            <!-- Loading overlay -->
            <div class="absolute inset-0 bg-gray-50 flex items-center justify-center z-10" id="loadingOverlay">
                <div class="text-center">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mb-4"></div>
                    <p class="text-sm text-gray-600">Caricamento contenuto SCORM...</p>
                </div>
            </div>
            
            <!-- Error overlay -->
            <div class="absolute inset-0 bg-red-50 hidden items-center justify-center z-20" id="errorOverlay">
                <div class="text-center max-w-md mx-auto p-6">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Errore di caricamento</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Il contenuto SCORM non può essere caricato. 
                        Verifica la tua connessione internet e riprova.
                    </p>
                    
                    <div class="space-y-3">
                        <button type="button" 
                                onclick="reloadContent()" 
                                class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Riprova
                        </button>
                        
                        <a href="{{ route('courses.show', $course) }}" 
                           class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Torna al Corso
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- SCORM iframe -->
            <iframe id="scormFrame" 
                    class="w-full h-full border-0 bg-white"
                    src="{{ $launchUrl }}"
                    title="{{ $scormPackage->title }}"
                    allow="fullscreen; autoplay; encrypted-media; geolocation; microphone; camera"
                    sandbox="allow-scripts allow-same-origin allow-forms allow-modals allow-popups allow-top-navigation allow-downloads">
            </iframe>
        </main>
    </div>
    
    <!-- SCORM API Implementation -->
    <script>
        // SCORM API 2004 e 1.2 compatibile
        const ScormAPI = {
            // SCORM 2004 API
            Initialize: function(parameter) {
                console.log('SCORM 2004: Initialize called with', parameter);
                return "true";
            },
            
            Terminate: function(parameter) {
                console.log('SCORM 2004: Terminate called with', parameter);
                this.Commit('');
                return "true";
            },
            
            GetValue: function(element) {
                console.log('SCORM 2004: GetValue called for', element);
                
                // Mappatura dei valori SCORM comuni
                const scormValues = {
                    // Learner info
                    "cmi.learner_id": "{{ auth()->user()->id }}",
                    "cmi.learner_name": "{{ auth()->user()->name }}",
                    "cmi.learner_preference.language": "{{ app()->getLocale() }}",
                    
                    // Lesson info
                    "cmi.completion_status": "incomplete",
                    "cmi.success_status": "unknown",
                    "cmi.entry": "ab-initio",
                    "cmi.mode": "normal",
                    "cmi.launch_data": "",
                    "cmi.max_time_allowed": "",
                    "cmi.time_limit_action": "continue,no message",
                    "cmi.total_time": "PT0H0M0S",
                    "cmi.session_time": "PT0H0M0S",
                    
                    // Scores
                    "cmi.score.scaled": "",
                    "cmi.score.raw": "",
                    "cmi.score.min": "0",
                    "cmi.score.max": "100",
                    
                    // Progress
                    "cmi.progress_measure": "",
                    "cmi.completion_threshold": "",
                    
                    // SCORM 1.2 compatibility
                    "cmi.core.student_id": "{{ auth()->user()->id }}",
                    "cmi.core.student_name": "{{ auth()->user()->name }}",
                    "cmi.core.lesson_status": "incomplete",
                    "cmi.core.entry": "ab-initio",
                    "cmi.core.lesson_mode": "normal",
                    "cmi.core.total_time": "00:00:00",
                    "cmi.core.score.raw": "",
                    "cmi.core.score.min": "0",
                    "cmi.core.score.max": "100"
                };
                
                return scormValues[element] || "";
            },
            
            SetValue: function(element, value) {
                console.log('SCORM: SetValue called for', element, 'with value', value);
                
                // Qui potresti salvare i dati nel database
                // Per ora logghiamo solamente
                
                return "true";
            },
            
            Commit: function(parameter) {
                console.log('SCORM: Commit called with', parameter);
                return "true";
            },
            
            GetLastError: function() {
                return "0";
            },
            
            GetErrorString: function(errorCode) {
                const errors = {
                    "0": "No error",
                    "101": "General exception",
                    "102": "General initialization failure",
                    "103": "Already initialized",
                    "104": "Content instance terminated",
                    "111": "General termination failure",
                    "112": "Termination before initialization",
                    "113": "Termination after termination",
                    "122": "Retrieve data before initialization",
                    "123": "Retrieve data after termination",
                    "132": "Store data before initialization",
                    "133": "Store data after termination",
                    "142": "Commit before initialization",
                    "143": "Commit after termination",
                    "201": "General argument error",
                    "301": "General get failure",
                    "401": "General set failure",
                    "402": "General set failure",
                    "403": "Data model element value not initialized",
                    "404": "Data model element is read only",
                    "405": "Data model element is write only"
                };
                return errors[errorCode] || "Unknown error";
            },
            
            GetDiagnostic: function(parameter) {
                return `Diagnostic for parameter: ${parameter}`;
            },
            
            // SCORM 1.2 API methods
            LMSInitialize: function(parameter) {
                return this.Initialize(parameter);
            },
            
            LMSFinish: function(parameter) {
                return this.Terminate(parameter);
            },
            
            LMSGetValue: function(element) {
                return this.GetValue(element);
            },
            
            LMSSetValue: function(element, value) {
                return this.SetValue(element, value);
            },
            
            LMSCommit: function(parameter) {
                return this.Commit(parameter);
            },
            
            LMSGetLastError: function() {
                return this.GetLastError();
            },
            
            LMSGetErrorString: function(errorCode) {
                return this.GetErrorString(errorCode);
            },
            
            LMSGetDiagnostic: function(parameter) {
                return this.GetDiagnostic(parameter);
            }
        };
        
        // Esponi le API globalmente
        window.API_1484_11 = ScormAPI;  // SCORM 2004
        window.API = ScormAPI;          // SCORM 1.2
        
        // Funzioni di controllo del player
        function toggleFullscreen() {
            const player = document.getElementById('scormPlayer');
            
            if (!document.fullscreenElement) {
                player.requestFullscreen().catch(err => {
                    console.log('Fullscreen error:', err);
                });
            } else {
                document.exitFullscreen();
            }
        }
        
        function reloadContent() {
            const iframe = document.getElementById('scormFrame');
            const loading = document.getElementById('loadingOverlay');
            const error = document.getElementById('errorOverlay');
            
            // Mostra loading, nascondi errore
            loading.style.display = 'flex';
            error.style.display = 'none';
            
            // Ricarica iframe
            iframe.src = iframe.src;
        }
        
        // Gestione degli eventi dell'iframe
        document.addEventListener('DOMContentLoaded', function() {
            const iframe = document.getElementById('scormFrame');
            const loading = document.getElementById('loadingOverlay');
            const error = document.getElementById('errorOverlay');
            
            // Nasconde loading quando il contenuto è caricato
            iframe.addEventListener('load', function() {
                setTimeout(() => {
                    loading.style.display = 'none';
                    
                    // Prova a iniettare gli stili personalizzati nell'iframe
                    injectCustomStyles();
                }, 500);
            });
            
            // Mostra errore se il caricamento fallisce
            iframe.addEventListener('error', function() {
                loading.style.display = 'none';
                error.style.display = 'flex';
            });
            
            // Auto-inizializza SCORM quando il contenuto è pronto
            iframe.addEventListener('load', function() {
                setTimeout(() => {
                    ScormAPI.Initialize('');
                }, 1000);
            });
        });
        
        // Funzione per iniettare stili personalizzati nell'iframe SCORM
        function injectCustomStyles() {
            try {
                const iframe = document.getElementById('scormFrame');
                const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                
                // Verifica se possiamo accedere al contenuto dell'iframe (stesso dominio)
                if (iframeDoc) {
                    // Crea un elemento style con i nostri CSS personalizzati
                    const customStyles = document.getElementById('scormCustomStyles').innerHTML;
                    const styleElement = iframeDoc.createElement('style');
                    styleElement.type = 'text/css';
                    styleElement.innerHTML = customStyles;
                    
                    // Aggiungi gli stili al head dell'iframe
                    const head = iframeDoc.head || iframeDoc.getElementsByTagName('head')[0];
                    if (head) {
                        head.appendChild(styleElement);
                        console.log('[SCORM] ✓ Stili personalizzati iniettati nel contenuto SCORM');
                        
                        // Aggiungi anche font di Google se non presente
                        const existingFontLink = iframeDoc.querySelector('link[href*="fonts.bunny.net"]');
                        if (!existingFontLink) {
                            const fontLink = iframeDoc.createElement('link');
                            fontLink.rel = 'preconnect';
                            fontLink.href = 'https://fonts.bunny.net';
                            head.appendChild(fontLink);
                            
                            const fontStyleLink = iframeDoc.createElement('link');
                            fontStyleLink.href = 'https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap';
                            fontStyleLink.rel = 'stylesheet';
                            head.appendChild(fontStyleLink);
                        }
                    }
                } else {
                    console.log('[SCORM] ⚠ Impossibile accedere al contenuto dell\'iframe (CORS restriction)');
                }
            } catch (e) {
                console.log('[SCORM] ⚠ Impossibile iniettare stili personalizzati:', e.message);
                console.log('[SCORM] 💡 Il contenuto SCORM potrebbe essere su un dominio diverso (CORS)');
            }
        }
        
        // Salvataggio automatico
        setInterval(function() {
            ScormAPI.Commit('');
        }, 30000); // Ogni 30 secondi
        
        // Salva quando l'utente cambia tab/finestra
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                ScormAPI.Commit('');
            }
        });
        
        // Termina sessione quando si esce
        window.addEventListener('beforeunload', function() {
            ScormAPI.Terminate('');
        });
        
        console.log('SCORM Player initialized for:', '{{ $scormPackage->title }}');
    </script>
</body>
</html>