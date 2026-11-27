# PROJECT_MANIFEST.md — Base1 Starter Kit

**Ultimo aggiornamento:** 27 novembre 2026
**Repository:** `AldoLaraB/base1`
**Branch stabile:** `master`
**Ultimo commit:** `5c65eaf`
**Release di riferimento:** commit `1f7667f` (messaggio `v1.0.0-laravel13`, tag git ancora da creare)

---

## 0. Cos'è Base1 (e cosa non è)

**Base1 è uno starter kit Laravel riutilizzabile, non un progetto.**

Serve a creare rapidamente nuovi progetti Laravel partendo da una base già solida: autenticazione, ruoli, permessi, media, avatar, API, blog, test e configurazione di sicurezza.

### Base1 è
- una base tecnica;
- un acceleratore per nuovi progetti;
- un insieme di moduli generici e testati;
- un repository di riferimento con versioni e tag;
- un punto di partenza da copiare/adattare.

### Base1 non è
- APT;
- Torneo;
- un prodotto finito;
- un dominio applicativo;
- un contenitore di logica di business specifica;
- un progetto da deployare “così com'è” in produzione.

> **Regola d'oro:** se una funzionalità serve solo a un progetto specifico, non deve entrare nel core di Base1. Può diventare un modulo opzionale o restare nel progetto consumatore.

---

## 1. Scopo e principi

Base1 deve rendere ogni nuovo progetto:

- **più veloce da avviare**;
- **più sicuro by default**;
- **più coerente** come struttura e convenzioni;
- **più facile da testare**;
- **più facile da aggiornare** quando Base1 evolve.

### Principi guida

1. **Core stabile, moduli opzionali.**
2. **Nessun dominio specifico nel core.**
3. **Ogni capability ha test.**
4. **Ogni scelta tecnica è documentata.**
5. **Sicurezza e autorizzazione non sono opzionali.**
6. **La documentazione fa parte del prodotto.**
7. **Le release sono versionate con tag.**
8. **Un nuovo progetto deve poter partire in pochi minuti.**

---

## 2. Stato attuale del repository

| Campo | Valore |
|---|---|
| Framework | Laravel 13.x |
| PHP | `^8.3` (consigliato 8.4) |
| Database | MySQL 8+ / SQLite per test e sviluppo locale |
| Auth web | Laravel Breeze 2.4 |
| API | Laravel Sanctum 4.5 |
| Ruoli e permessi | `spatie/laravel-permission` 8.x |
| Media | `intervention/image` 3.x + `HasMedia` polimorfico |
| Blog editor | Quill 2 |
| Sanitizzazione HTML | `mews/purifier` 3.4 |
| Frontend | Blade + Alpine.js + Tailwind CSS 3 + Vite 7 |
| Test | Pest 4 |
| Code style | Laravel Pint |
| Ultima suite | **89 test passati, 247 assertions** |
| Vulnerabilità npm | 0 |

### Cosa contiene oggi

- Autenticazione completa (login, registrazione, reset password, verifica email).
- Profilo utente, cambio password, cancellazione account.
- Ruoli e permessi con Spatie (`admin`, `editor`, `user`).
- API auth con Sanctum e `UserResource`.
- Media polimorfici e avatar.
- Blog con editor WYSIWYG, tag, commenti, newsletter, SEO e sitemap.
- Middleware admin e policy di autorizzazione.
- Test Pest per auth, profilo, API, ruoli, media, avatar e blog.

---

## 3. Architettura: Core + Moduli + Dominio

Base1 deve essere pensato su tre livelli.

| Livello | Cosa contiene | Sempre presente? |
|---|---|---|
| **Core** | Auth, utenti, ruoli, permessi, profilo, avatar, media, API auth, layout, test, sicurezza | Sì |
| **Moduli opzionali** | Blog, newsletter, admin panel, impostazioni, contenuti, SEO avanzato | Attivabili/rimovibili |
| **Dominio** | APT, Torneo, e-commerce, gestionale, ecc. | Mai dentro Base1 |

### Core

Il core è ciò che serve praticamente a ogni progetto:

- `User`, `Media`, ruoli e permessi;
- Breeze + Sanctum;
- profilo e avatar;
- `HasMedia`;
- layout base;
- eccezioni e sicurezza;
- test dei mattoni fondamentali.

### Moduli opzionali

I moduli sono funzionalità utili ma non universali. Devono poter essere:

- inclusi;
- esclusi;
- rimossi senza rompere il core;
- documentati come opzionali.

**Modulo Blog** è oggi incluso nel repository, ma va considerato un modulo verticale, non parte del core. Un progetto senza blog dovrebbe poterlo rimuovere senza toccare auth, media o API.

### Dominio

Il dominio non entra mai in Base1. Esempi di cose che devono restare fuori:

- previsioni e valutazione forecast di APT;
- tornei, squadre, giocatori e classifiche di Torneo;
- regole di business specifiche;
- entità e flussi di uno specifico prodotto.

---

## 4. Moduli inclusi

### 4.1 Auth & Profilo (Core)

- Login, registrazione, logout.
- Reset password.
- Verifica email.
- Conferma password.
- Modifica profilo.
- Cambio password.
- Cancellazione account.
- Avatar con collection `avatar`.

### 4.2 Ruoli e Permessi (Core)

- Spatie Permission.
- Ruoli: `admin`, `editor`, `user`.
- Permessi base per utenti, profilo e media.
- Middleware `admin`.
- Policy per blog e commenti.
- `User::isAdmin()`.

### 4.3 Media (Core)

- Tabella `media` polimorfica.
- Trait `HasMedia`:
  - `media()`;
  - `primaryMedia()`;
  - `getMediaByCollection()`;
  - `addMedia()`;
  - `deleteMedia()`.
- Collection: `avatar`, `cover`, `content`, `post`, `gallery`, `default`.
- Storage sul disk `public`.
- Ottimizzazione immagini con Intervention Image.
- Cover blog convertite in WebP.
- Cleanup file e directory vuote.

### 4.4 API (Core)

- Sanctum.
- `POST /api/login`.
- `POST /api/register`.
- `GET /api/user`.
- `GET /api/me`.
- `POST /api/logout`.
- `UserResource` con ruoli, permessi e avatar.

### 4.5 Blog (Modulo opzionale)

Il blog è **monolingua inglese** e **admin-only** per la pubblicazione.

#### Accesso

- Chiunque può leggere i post pubblicati.
- Solo `admin` può creare, modificare, pubblicare ed eliminare post.
- `editor` e `user` non possono pubblicare.
- Gli utenti autenticati possono commentare.
- I guest possono leggere i commenti.
- L’admin può nascondere, approvare o eliminare commenti.

#### Contenuti

- Post in bozza o pubblicati.
- Pubblicazione programmata tramite `published_at`.
- Slug generato alla creazione e mantenuto stabile.
- Tag e pagine tag.
- Cover image tramite media.
- Editor Quill.
- HTML sanitizzato con HTMLPurifier.
- Embed YouTube normalizzati; iframe estranei rimossi.
- Commenti con moderazione admin.

#### SEO

- Title, description, canonical, robots.
- Open Graph e Twitter Card.
- JSON-LD `BlogPosting` e `BreadcrumbList`.
- Sitemap blog (`public/blog-sitemap.xml`).
- `robots.txt` aggiornato.

#### Newsletter

- Iscrizione opt-in.
- Token di unsubscribe.
- Invio email in coda ai soli iscritti attivi.
- `notified_at` per evitare invii doppi.
- Post programmati notificati dal comando `blog:notify-scheduled`.
- Pannello admin per gli iscritti.

#### Route blog

Pubbliche:

```text
GET  /blog
GET  /blog/{slug}
GET  /blog/tag/{tag}
POST /blog/{slug}/comments          (auth)
DELETE /blog/comments/{comment}     (auth + policy)
POST /newsletter/subscribe
GET  /newsletter/unsubscribe/{token}
```

Admin:

```text
GET    /admin/blog
GET    /admin/blog/create
POST   /admin/blog
GET    /admin/blog/{post}/edit
PUT    /admin/blog/{post}
DELETE /admin/blog/{post}
GET    /admin/blog/{post}/comments
PATCH  /admin/blog/comments/{comment}/toggle
DELETE /admin/blog/comments/{comment}
GET    /admin/blog/newsletter/subscribers
DELETE /admin/blog/newsletter/subscribers/{subscriber}
```

#### Comandi e scheduler

```bash
php artisan blog:sitemap
php artisan blog:notify-scheduled
```

Scheduler in `routes/console.php`:

- `blog:sitemap` → giornaliero;
- `blog:notify-scheduled` → ogni 5 minuti.

In produzione serve un queue worker per le email e un cron per lo scheduler.

---

## 5. Cosa NON deve entrare in Base1

Non inserire nel core:

- entità di dominio (forecast, tornei, ordini, prodotti, ecc.);
- regole di business specifiche;
- route o viste legate a un singolo cliente;
- credenziali o dati reali;
- segreti;
- logiche di pagamento;
- integrazioni provider specifiche non astratte.

Se una funzionalità è riutilizzabile, va nel core o in un modulo con contratto chiaro. Se non lo è, resta nel progetto consumatore.

---

## 6. Struttura del progetto

```text
base1/
├── app/
│   ├── Actions/
│   │   └── Blog/
│   ├── Console/Commands/Blog/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/Blog/
│   │   │   ├── Api/
│   │   │   ├── Auth/
│   │   │   ├── Blog/
│   │   │   └── Profile/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Jobs/Blog/
│   ├── Mail/Blog/
│   ├── Models/
│   ├── Observers/Blog/
│   ├── Policies/
│   ├── Providers/
│   ├── Services/Blog/
│   └── Traits/
├── config/
│   ├── blog.php
│   ├── purifier.php
│   └── seo.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/blog/
│       ├── blog/
│       ├── components/
│       ├── emails/blog/
│       └── layouts/
├── routes/
│   ├── api.php
│   ├── auth.php
│   ├── blog.php
│   ├── console.php
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
└── PROJECT_MANIFEST.md
```

---

## 7. Database

### Tabelle core

- `users`
- `media`
- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`
- `personal_access_tokens`
- tabelle Spatie Permission

### Tabelle modulo blog

- `posts`
- `tags`
- `post_tag`
- `comments`
- `newsletter_subscribers`

### `posts`

| Colonna | Tipo | Note |
|---|---|---|
| id | bigint | PK |
| user_id | foreignId nullable | autore |
| title | string | |
| slug | string unique | stabile dopo la creazione |
| content | longText | HTML o Markdown |
| status | string | `draft`, `published` |
| published_at | timestamp nullable | pubblicazione/programmazione |
| notified_at | timestamp nullable | newsletter |
| views | unsignedBigInteger | |
| timestamps | | |

### `comments`

| Colonna | Tipo | Note |
|---|---|---|
| id | bigint | PK |
| post_id | foreignId | cascade delete |
| user_id | foreignId nullable | null on delete |
| content | text | |
| is_approved | boolean | default true |
| timestamps | | |

### `newsletter_subscribers`

| Colonna | Tipo | Note |
|---|---|---|
| id | bigint | PK |
| email | string unique | |
| token | string(64) unique | unsubscribe |
| subscribed_at | timestamp nullable | |
| unsubscribed_at | timestamp nullable | |
| timestamps | | |

---

## 8. Modelli principali

- `User`: auth, ruoli, media, avatar, `isAdmin()`.
- `Media`: media polimorfici, URL, path, conversioni.
- `Post`: blog, stato, visibilità, contenuto sicuro, cover.
- `Tag`: tassonomia e tag pubblicati.
- `Comment`: commenti e approvazione.
- `NewsletterSubscriber`: iscrizione, token, unsubscribe.

---

## 9. Sicurezza

- Breeze + Sanctum.
- Ruoli e permessi Spatie.
- Middleware `admin` per l’area blog.
- Policy `PostPolicy` e `CommentPolicy`.
- FormRequest per validazione.
- Nessun `$request->all()` nei nuovi flussi.
- HTMLPurifier per il contenuto blog.
- Upload media validati e ri-encodati.
- Cover in WebP.
- Rate limit su commenti e newsletter.
- CSRF standard Laravel 13.
- Session serialization JSON.
- Cache `serializable_classes = false`.
- Newsletter opt-in con unsubscribe.

---

## 10. Test e qualità

### Suite attuale

```text
89 test passati
247 assertions
```

Copertura:

- auth e profilo;
- API;
- ruoli e seeder;
- media e avatar;
- blog pubblico;
- admin blog;
- commenti e moderazione;
- newsletter e unsubscribe;
- post programmati;
- SEO/JSON-LD;
- sitemap;
- normalizzazione video embed.

### Comandi

```bash
npm run build
php artisan test
vendor/bin/pint --test
composer validate
npm audit
```

### Limiti attuali

- Nessun test browser/E2E (Dusk o simile).
- Email e queue testate con fake, non con invio reale.
- Nessun test di carico/performance.
- Larastan/PHPStan non ancora configurato.
- CI GitHub Actions non ancora presente.
- Pint globale ha ancora problemi preesistenti fuori dai file recenti.

---

## 11. Setup di un nuovo progetto da Base1

Checklist consigliata:

1. Clonare/copiare Base1 nel nuovo repository.
2. Rinominare `APP_NAME` e configurare `.env`.
3. `composer install`.
4. `npm install`.
5. `php artisan key:generate`.
6. `php artisan migrate`.
7. `php artisan db:seed`.
8. `php artisan storage:link`.
9. `npm run build`.
10. Aggiornare `config/seo.php` con nome, descrizione e logo del progetto.
11. Decidere se tenere o rimuovere il modulo Blog.
12. Aggiungere il dominio specifico **fuori** dal core.
13. Scrivere test per il dominio.
14. Aggiornare README e `PROJECT_MANIFEST.md` del nuovo progetto.
15. Creare il primo tag del nuovo progetto.

### Comandi base

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

---

## 12. Criteri di valutazione di Base1

Base1 va giudicato come **starter kit**, non come applicazione.

### Deve essere

- **generico**: niente dominio specifico;
- **disaccoppiato**: nessun riferimento a Torneo/APT o clienti;
- **modulare**: core e moduli separabili;
- **documentato**: setup, estensione, aggiornamento;
- **testato**: ogni capability ha test;
- **sicuro**: autorizzazioni, upload, sanitizzazione;
- **aggiornabile**: dipendenze e upgrade path;
- **versionato**: tag e changelog;
- **veloce da avviare**: setup chiaro e ripetibile.

### Domande di audit

1. Un nuovo progetto può partire in meno di 30 minuti?
2. Un progetto senza blog può rimuoverlo senza rompere il core?
3. Ci sono riferimenti a un progetto specifico?
4. Le migration e i seeder funzionano da zero?
5. I test coprono i mattoni base?
6. Le route admin sono davvero protette?
7. I segreti sono fuori dal repository?
8. La documentazione è sufficiente per un nuovo sviluppatore?
9. Base1 è aggiornabile senza riscrivere i progetti?
10. Il core è più piccolo del valore che aggiunge?

---

## 13. Versioning e release

- Branch stabile: `master`.
- Release attuale: commit `1f7667f` (messaggio `v1.0.0-laravel13`).
- Tag git: ancora da creare.
- Le modifiche vanno su branch dedicati.
- Prima del merge: test, build, Pint, audit.
- Dopo il merge: tag di release.
- Aggiornare `PROJECT_MANIFEST.md` e `README.md` a ogni release.

### Prossimi tag suggeriti

```text
v1.1.0  — miglioramenti blog / documentazione
v1.2.0  — CI, Larastan, hardening
v2.0.0  — eventuale separazione Core + Moduli
```

---

## 14. Gap noti e prossimi passi

### P0 — prima di usare Base1 su un nuovo progetto

- Aggiungere CI GitHub Actions.
- Aggiungere Larastan/PHPStan.
- Decidere se il blog è un modulo opzionale o parte della base.
- Documentare la procedura di rimozione del blog.
- Verificare il setup da zero su un ambiente pulito.

### P1 — qualità e manutenzione

- Aggiungere test E2E sui flussi principali.
- Configurare Larastan.
- Uniformare Pint sull’intero repository.
- Aggiungere changelog.
- Aggiungere una pagina/modulo impostazioni, se serve a più progetti.
- Valutare un admin panel generico.

### P2 — evoluzione

- Rendere il blog un pacchetto/modulo separato.
- Aggiungere un sistema di feature flag per i moduli.
- Aggiungere una vera pipeline di release.
- Valutare un pacchetto Composer privato per il core.

---

## 15. Credenziali di sviluppo

| Campo | Valore |
|---|---|
| Email admin | `admin@example.com` |
| Password admin | `password123` |

> Cambiare la password prima di qualsiasi ambiente condiviso. In produzione usare `ADMIN_PASSWORD` o una procedura sicura.

---

## 16. Changelog del manifest

- **27/11/2026** — Riscrittura come manifest di Base1 Starter Kit.
  - Laravel 13.
  - PHP ^8.3.
  - Blog module.
  - Core + Moduli.
  - Criteri di audit.
  - Stato test e gap noti.

---

_Documento vivo. Aggiornarlo a ogni release o cambio strutturale di Base1._
