# Mini Framework PHP

*[Read this file in English »](README.md)*

Un framework PHP leggero costruito interamente da zero — senza package Composer, senza librerie di terze parti — per comprendere a fondo i meccanismi che alimentano i framework moderni come Laravel e Symfony.

Questo progetto è stato costruito in modo incrementale durante lo studio dei fondamenti PHP (variabili, array, funzioni, OOP) fino ad arrivare a concetti architetturali avanzati (routing, dependency injection, middleware, autenticazione).

## Perché questo progetto esiste

La maggior parte degli sviluppatori PHP impara Laravel senza mai capire cosa succede "sotto il cofano". Questo progetto fa il contrario: costruisce prima il cofano.

Ogni componente infrastrutturale qui presente — il router, il livello database, il container di dependency injection, la pipeline dei middleware, il sistema di autenticazione — è stato scritto manualmente prima di toccare un framework, per capire *perché* i framework sono progettati nel modo in cui lo sono.

## Funzionalità

- **Router personalizzato** — supporta GET, POST, PATCH, PUT e DELETE, con method spoofing tramite input nascosti `_method` (poiché i browser supportano nativamente solo GET/POST)
- **Sistema di Middleware** — middleware `guest` e `auth` a livello di rotta, risolti tramite una mappa centralizzata
- **Container di Dependency Injection** — un semplice container `bind()` / `resolve()` con una facade statica `App` per l'accesso globale
- **Livello database** — un wrapper PDO con prepared statements (protezione da SQL injection), un'API di query fluida (`->find()`, `->findOrFail()`, `->get()`) e configurazione centralizzata
- **Architettura MVC** — separazione netta tra Controllers, Views e infrastruttura core (`Core/`)
- **Autenticazione** — registrazione, login, logout, hashing delle password (`password_hash` / `password_verify`) e guard di autenticazione basati su sessione
- **Validazione dei form** — una classe `Validator` riutilizzabile più un oggetto di validazione dedicato `LoginForm`
- **Flash messaging e old input** — messaggi flash basati su sessione e ripopolamento dei dati ("old input") dopo invii di form non riusciti (lo stesso pattern UX usato da Laravel)
- **Risorsa CRUD completa** — un'applicazione Notes che dimostra le azioni `index`, `show`, `create`, `store`, `edit`, `update` e `destroy` seguendo le convenzioni di naming RESTful
- **Protezione XSS** — escaping dell'output tramite `htmlspecialchars()` su tutti i contenuti generati dall'utente
- **Codebase con namespace e autoload** — namespacing in stile PSR (`Core\`, `Http\Forms\`) con un autoloader personalizzato basato su `spl_autoload_register`

## Panoramica dell'architettura

```
project/
├── public/
│   └── index.php          # Unico punto di ingresso — tutte le richieste passano da qui
├── Core/                  # Componenti interni del framework
│   ├── Router.php         # Matching delle rotte, gestione metodi HTTP, dispatch middleware
│   ├── Container.php      # Container di dependency injection
│   ├── App.php            # Facade statica per il container
│   ├── Database.php       # Wrapper PDO con prepared statements
│   ├── Validator.php      # Regole di validazione riutilizzabili
│   ├── Session.php        # Helper di sessione, flash messages, old input
│   ├── Response.php        # Costanti per i codici di stato HTTP
│   └── Middleware/
│       ├── Auth.php       # Blocca gli ospiti dalle rotte protette
│       └── Guest.php      # Blocca gli utenti autenticati dalle rotte solo-ospiti
├── Http/
│   └── Forms/
│       └── LoginForm.php  # Oggetto di validazione dedicato per il login
├── Controllers/
│   ├── notes/             # index, show, create, store, edit, update, destroy
│   ├── registration/      # create, store
│   └── sessions/          # create (form login), store (login), destroy (logout)
├── views/
│   ├── partials/          # head, nav, footer — componenti di layout condivisi
│   └── notes/, registration/, sessions/
├── routes.php             # Definizione di tutte le rotte
├── functions.php          # Funzioni helper globali (view, abort, redirect, old, authorize)
├── config.php             # Configurazione del database
└── bootstrap.php          # Binding del container, bootstrap dell'applicazione
```

## Decisioni architetturali principali

**Perché un Container?** Invece di istanziare manualmente `Database` (con tutta la sua configurazione) in ogni singolo controller, viene registrato una sola volta in `bootstrap.php` e risolto ovunque tramite `App::resolve(Database::class)`.

**Perché il method spoofing?** I form HTML supportano nativamente solo GET e POST. Per seguire correttamente le convenzioni REST per l'aggiornamento (`PATCH`) e l'eliminazione (`DELETE`) delle risorse, un input nascosto `_method` segnala al router di trattare una richiesta POST come il verbo effettivamente desiderato.

**Perché una mappa di Middleware invece di catene if/else?** Con la crescita del numero di rotte protette, i controlli di autorizzazione hardcoded all'interno del router diventano insostenibili. Una tabella di lookup `Middleware::resolve()` disaccoppia completamente la definizione delle rotte dalla logica di autorizzazione.

**Perché i prepared statements ovunque?** Ogni singola query al database in questo progetto utilizza il binding dei parametri (`?` o placeholder nominati) — mai interpolazione di stringhe — per eliminare il rischio di SQL injection alla radice.

## Eseguire il progetto

```bash
# Avviare il server MySQL (tramite Homebrew, MAMP o il metodo preferito)

# Avviare il server integrato di PHP, puntando alla cartella public/
php -S localhost:8000 -t public

# Visitare
http://localhost:8000
```

## Cosa ho imparato

Costruire questo progetto da zero — invece di iniziare direttamente con Laravel — mi ha dato una comprensione reale di:

- Come un router fa effettivamente il matching tra un URI, un metodo HTTP e un controller
- Perché esistono i container di dependency injection e quale problema risolvono
- Come funzionano realmente le sessioni, i cookie e lo stato di autenticazione
- Perché i framework separano Controllers, Views e Models
- La differenza reale tra `GET`, `POST`, `PATCH` e `DELETE` — e perché i browser non li supportano tutti nativamente
- Come difendersi da SQL injection e XSS a livello di codice, non solo in teoria

## Stack tecnologico

- PHP 8.4
- MySQL
- Tailwind CSS (CDN)
- Nessun framework, nessun package Composer — PHP puro

## Autore

Realizzato da Doğuş, come parte di un percorso autodidatta verso lo sviluppo professionale PHP/Laravel.

---

*Questo progetto segue il corso "PHP for Beginners" di Laracasts come guida strutturale, esteso e adattato con scelte architetturali personalizzate.*
