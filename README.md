# SCORM Learning Management System

Un sistema completo di gestione dell'apprendimento (LMS) sviluppato con Laravel 12 che supporta completamente il formato SCORM per contenuti e-learning interattivi.

## 🚀 Caratteristiche Principali

### ✅ Gestione SCORM Completa
- Upload e processamento automatico di pacchetti SCORM (ZIP)
- Parsing automatico di manifest `imsmanifest.xml`
- Estrazione e gestione SCO (Sharable Content Objects)
- API SCORM runtime completa (Initialize, GetValue, SetValue, Commit, Terminate)
- Tracking dettagliato del progresso studente
- Player SCORM integrato con interfaccia dedicata

### 👥 Sistema di Ruoli e Permessi
- **Amministratori**: Gestione completa della piattaforma, utenti e corsi
- **Istruttori**: Creazione e gestione dei propri corsi, upload SCORM
- **Studenti**: Iscrizione ai corsi e fruizione contenuti SCORM
- Sistema di autorizzazioni granulare con Laravel Policies

### 📊 Dashboard e Analytics
- Dashboard personalizzate per ogni tipo di utente
- Grafici interattivi con Chart.js per visualizzare:
  - Attività giornaliere degli utenti
  - Progressi di completamento corsi
  - Statistiche di iscrizione e engagement
- Monitoraggio in tempo reale dell'attività degli studenti

### 🎨 Interfaccia Moderna
- Design responsive con TailwindCSS e DaisyUI
- Supporto multi-tema (Light, Dark, Corporate, Retro)
- Interfaccia intuitiva e accessibile
- Componenti interattivi con Alpine.js

### 🔐 Autenticazione e Sicurezza
- Sistema di autenticazione completo con Laravel Breeze
- API authentication con Laravel Sanctum
- Protezione CSRF per tutte le operazioni
- Validazione robusta dei dati di input

## 🛠️ Stack Tecnologico

- **Backend**: Laravel 12, PHP 8.2
- **Database**: SQLite (configurable per MySQL/PostgreSQL)
- **Frontend**: TailwindCSS 4.0, DaisyUI, Alpine.js, Chart.js
- **Testing**: Pest con PHPUnit
- **API**: Laravel Sanctum per autenticazione
- **File Management**: League Flysystem per gestione pacchetti SCORM
- **Permissions**: Spatie Laravel Permission

## 📦 Installazione

### Prerequisiti
- PHP 8.2+
- Composer
- Node.js 20.19+ o 22.12+
- Laravel Herd (raccomandato) o server web locale

### Setup Completo

1. **Clone del repository**
```bash
git clone [repository-url] scorm-learning
cd scorm-learning
```

2. **Installazione dipendenze**
```bash
composer install
npm install
```

3. **Configurazione ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database e Permessi**
```bash
php artisan migrate:fresh --seed
```

5. **Build assets**
```bash
npm run build
# oppure per development
npm run dev
```

6. **Avvio del server** (se non usi Herd)
```bash
php artisan serve
```

## 👤 Utenti di Test

Il seeder crea automaticamente utenti di test:

| Ruolo | Email | Password | Capabilities |
|-------|-------|----------|--------------|
| Admin | admin@example.com | password | Gestione completa piattaforma |
| Instructor | instructor@example.com | password | Creazione e gestione corsi |
| Student | student@example.com | password | Fruizione corsi e contenuti |

## 🗄️ Struttura Database

### Tabelle Principali

- **courses**: Informazioni corsi (titolo, descrizione, obiettivi, stato pubblicazione)
- **scorm_packages**: Pacchetti SCORM caricati (manifest, metadata, file)
- **user_course_enrollments**: Iscrizioni utenti con tracking progresso
- **scorm_tracking**: Dati SCORM dettagliati per elemento
- **users**: Gestione utenti con sistema ruoli integrato

### Relazioni
- Un corso può avere più pacchetti SCORM
- Un utente può essere iscritto a più corsi
- Ogni iscrizione traccia il progresso individuale
- I dati SCORM sono associati a utente + pacchetto specifico

## 🚀 Utilizzo

### Per Amministratori
1. Accedi con credenziali admin
2. Gestisci utenti dal pannello amministrazione
3. Monitora l'attività generale della piattaforma
4. Visualizza statistiche globali

### Per Istruttori  
1. Crea nuovi corsi dal dashboard
2. Carica pacchetti SCORM (file ZIP) 
3. Gestisci iscrizioni studenti
4. Monitora progressi e completamenti

### Per Studenti
1. Esplora corsi disponibili
2. Iscriviti ai corsi di interesse
3. Avvia contenuti SCORM integrati
4. Traccia automaticamente i tuoi progressi

## 🧪 Testing

### Esecuzione Test
```bash
# Tutti i test
php artisan test

# Test specifici
php artisan test --filter=CourseControllerTest

# Con coverage
php artisan test --coverage
```

### Struttura Test
- **Feature Tests**: Test API controllers completi
- **Unit Tests**: Test logica business e servizi  
- **Database**: RefreshDatabase per isolamento test
- **Factories**: Dati di test realistici per modelli

## 📁 Struttura Progetto

```
app/
├── Http/Controllers/
│   ├── Api/              # API REST per corsi e SCORM
│   │   ├── CourseController.php
│   │   ├── ScormApiController.php
│   │   └── ScormPackageController.php
│   └── Web/              # Controllers interfaccia web
│       ├── DashboardController.php
│       └── CourseWebController.php
├── Models/               # Eloquent models
│   ├── Course.php
│   ├── ScormPackage.php
│   ├── UserCourseEnrollment.php
│   └── ScormTracking.php
├── Policies/             # Autorizzazioni
└── Services/             # Logica business
    └── ScormService.php  # Processamento pacchetti SCORM

resources/
├── views/
│   ├── layouts/app.blade.php    # Layout principale
│   ├── dashboard.blade.php      # Dashboard multi-ruolo
│   ├── courses/                 # Viste gestione corsi
│   └── scorm/player.blade.php   # Player SCORM dedicato
└── js/app.js             # Alpine.js + Chart.js setup

database/
├── migrations/           # Schema database
├── factories/            # Test data factories  
└── seeders/             # Ruoli e permessi iniziali
```

## 🔗 API Endpoints

### Corsi
- `GET /api/courses` - Lista corsi (filtrata per ruolo)
- `POST /api/courses` - Creazione corso (instructor+)
- `GET /api/courses/{id}` - Dettagli corso
- `PUT /api/courses/{id}` - Aggiornamento corso
- `DELETE /api/courses/{id}` - Eliminazione corso
- `POST /api/courses/{id}/enroll` - Iscrizione studente

### SCORM Runtime API
- `POST /api/scorm/{course}/{package}/initialize` - Inizializzazione sessione
- `POST /api/scorm/{course}/{package}/get-value` - Lettura dati SCORM
- `POST /api/scorm/{course}/{package}/set-value` - Scrittura dati SCORM  
- `POST /api/scorm/{course}/{package}/commit` - Salvataggio dati
- `POST /api/scorm/{course}/{package}/terminate` - Chiusura sessione

## 🎯 Caratteristiche SCORM Implementate

### Standard Supportati
- **SCORM 1.2**: Compatibilità completa
- **SCORM 2004**: Supporto esteso previsto

### Elementi Tracking
- `cmi.core.lesson_status` (completed, incomplete, failed, passed)
- `cmi.core.score.raw` - Punteggio numerico
- `cmi.core.score.min/max` - Range punteggio
- `cmi.core.session_time` - Tempo sessione
- `cmi.core.total_time` - Tempo totale
- `cmi.suspend_data` - Dati persistenti personalizzati
- `cmi.interactions.*` - Tracking interazioni dettagliate

### Player Features
- Interfaccia fullscreen dedicated
- Auto-save progresso ogni 30 secondi
- Gestione eventi browser (cambio tab, chiusura)
- Error handling robusto
- API SCORM JavaScript globale

## 🔧 Configurazione Avanzata

### Variabili Ambiente
```env
# SCORM Configuration
SCORM_STORAGE_PATH=storage/app/scorm
SCORM_EXTRACT_PATH=storage/app/scorm/extracted
SCORM_MAX_FILE_SIZE=50M

# Database
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Customizzazione Temi
L'applicazione supporta temi DaisyUI personalizzabili:
- Corporate (default)
- Light/Dark mode
- Retro theme
- Temi personalizzati configurabili

## 🚀 Deployment Produzione

### Docker (Raccomandato)
```dockerfile
# Dockerfile example per deployment
FROM php:8.2-fpm
# ... configurazione container
```

### Server Requirements
- PHP 8.2+ con estensioni: zip, xml, mbstring, sqlite3
- Web server (Nginx/Apache) 
- Node.js per build assets
- Spazio disco per pacchetti SCORM

### Ottimizzazioni
```bash
# Cache ottimizzate per produzione
php artisan config:cache
php artisan route:cache  
php artisan view:cache
php artisan event:cache

# Asset build produzione
npm run build
```

## 🤝 Contributing

1. Fork del progetto
2. Feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit (`git commit -m 'Add some AmazingFeature'`)
4. Push (`git push origin feature/AmazingFeature`)
5. Pull Request

### Coding Standards
- PSR-12 PHP Coding Standard
- Laravel Pint per formatting automatico
- Pest per testing
- Conventional Commits per messaggi

## 📝 License

Questo progetto è rilasciato sotto licenza MIT. Vedi `LICENSE` file per dettagli.

## 🆘 Support & Issues

Per bug, feature requests o domande:
1. Controlla la documentazione
2. Cerca negli issues esistenti  
3. Apri nuovo issue con template appropriato
4. Fornisci dettagli reproduction steps

## 🙏 Acknowledgments

- Laravel Framework per la base solida
- DaisyUI per i componenti UI eleganti
- Chart.js per visualizzazioni interattive
- Spatie per il sistema permessi
- Community Laravel per supporto e ispirazione

---

**Versione**: 1.0.0  
**Ultimo aggiornamento**: Dicembre 2024  
**Compatibilità Laravel**: 12.x  
**PHP Minimo**: 8.2

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
