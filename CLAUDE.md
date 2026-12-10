# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Projekt

Offizielle Business-Website von **Nils-Digital** (Inhaber: Nils Nehring, info@nils-digital.de).
Leistungen: KI-Automatisierung, Web-Entwicklung, App-Entwicklung, individuelle Lösungen.
Zielgruppe: KMU, Selbstständige, Freiberufler – Region Münster / Osnabrück / Ibbenbüren und
deutschlandweit.

Positionierung: professionell aber persönlich, "du bekommst mich direkt, kein anonymes Team".
**Reiner Firmenauftritt** – über andere zu berichten (Kunden, Kooperationen, Projekte) gehört
dazu, Privates über Nils selbst nicht. Danach ist der Blog im September 2026 ausgedünnt worden.
Alle Texte auf Deutsch, Du-/Ihr-Ansprache. **Code, Kommentare, Klassennamen, Routen und
Feldnamen ebenfalls auf Deutsch**, soweit es nicht Laravel-Konventionen bricht: Blade-Views und
Komponenten heißen `kopfzeile`, `beitragskachel`, `seiten/leistungen`; Eloquent-Modelle und
Migrationen bleiben englisch (`Post`, `Review`, `posts.published_at`), weil Laravel daraus
Tabellennamen und Beziehungen ableitet.

### Zwei Adressen, ein Stand

| Adresse | Was dort läuft |
|---|---|
| `https://nils-digital.de` | **noch die alte statische Seite** bei Strato, unverändert |
| `https://neu.nils-digital.de` | diese Laravel-Anwendung auf dem Hostinger-VPS, `noindex` |
| `http://localhost:8000` | lokale Entwicklung – hier wird gearbeitet |

Die Vorschau dient Nils ausschließlich dazu, das Layout auf echten Geräten zu prüfen. **Inhalte
werden dort nicht gepflegt** und fließen nicht zurück; die lokale SQLite-Datei ist beim Bauen die
Wahrheit. Der Domain-Umzug steht noch aus – bis dahin ist die alte Seite live.

## Der Umbau (Stand: September 2026)

Das Projekt war bis August 2026 eine statische HTML/CSS/JS-Seite mit einem kleinen PHP-Backend,
per FTP auf einen Strato-Webspace kopiert. Inhalte lagen als JSON in `assets/data/`, Kopf- und
Fußzeile wurden zur Laufzeit per `fetch()` nachgeladen, SEO-Tags für Blogbeiträge erst im Browser
gesetzt.

Seit dem Umbau ist es eine **Laravel-13-Anwendung mit Filament als Redaktion**. Die alte Seite
liegt vollständig unter `legacy/` und ist nur noch Quelle für den Import – **kein Vorbild mehr**.
Wer dort etwas nachschlägt, sollte wissen, dass die Lösung im neuen Stand meist bewusst anders ist:

| Früher | Heute |
|---|---|
| `js/include.js` lud Header/Footer per `fetch()`, Nav-Links trugen `data-path` statt `href` | Blade-Layout `components/layouts/oeffentlich.blade.php`, echte `href`s, funktioniert ohne JS |
| Inhalte in `assets/data/*.json`, von Hand gepflegt | Datenbank, gepflegt über Filament auf `/admin` |
| Meta-Tags für Beiträge per `post.js` im Browser gesetzt | `<x-seo>` rendert alles serverseitig ins HTML |
| Projekt-Karten doppelt (hart in `index.html` **und** in `projects.json`) | eine Quelle: Tabelle `projects` |
| `sitemap.xml` von Hand gepflegt | `SitemapController` erzeugt sie aus der Datenbank |
| Mini-Markdown-Parser in `js/post.js` | CommonMark serverseitig, `app/Support/Markdown.php` |
| Deployment per FTP/Filemanager | Push auf `main` → GitHub Actions → SSH → Docker |
| Cookie-Banner + Google Analytics nach Zustimmung | **kein Analytics, kein Banner** – Einbettungen laden erst auf Klick |

Der Import läuft über `php artisan import:legacy`. **Ohne `--ueberschreiben` fasst er vorhandene
Datensätze nicht an** – sobald in der Redaktion gearbeitet wurde, ist die Datenbank die Wahrheit
und nicht mehr die JSON-Datei. Beiträge werden über `posts.legacy_id` wiedererkannt; dieses Feld
trägt die 301-Weiterleitungen von `/pages/blog-post.html?id=N` und darf **nie neu vergeben
werden**.

## Entwickeln & Testen

```bash
php artisan serve      # → http://localhost:8000
npm run dev            # Vite, Assets + HMR
php artisan test       # 209 Tests
```

Beides muss laufen: ohne Vite fehlen Stylesheet und Schriften.

- **Datenbank:** lokal SQLite (`database/database.sqlite`), auf dem Server PostgreSQL.
  Migrationen müssen auf beiden laufen – keine SQLite- oder Postgres-Eigenheiten.
- **Redaktionszugang lokal:** `info@nils-digital.de` / `umbau-lokal`. Das ist der bewusst
  unbrauchbare Vorgabewert aus `DatabaseSeeder`; er greift nur, wenn `ADMIN_PASSWORT` leer und die
  Umgebung nicht `production` ist. In `production` legt der Seeder ohne gesetztes `ADMIN_PASSWORT`
  **gar keinen Zugang** an, sondern warnt – dort stattdessen `php artisan make:filament-user`.
- **Mail:** `MAIL_MAILER=log` – das Kontaktformular verschickt lokal nichts, die Mails landen in
  `storage/logs/laravel.log`. (Auf der alten Seite postete das Formular an die Produktions-URL;
  ein lokaler Test verschickte echte Mails. Das ist vorbei.)

## Architektur

### Seitengerüst
`components/layouts/oeffentlich.blade.php` ist das Grundgerüst aller öffentlichen Seiten. Es
zieht `<x-seo>`, die Schriften über `Vite::fonts()`, `<x-kopfzeile>` und `<x-fusszeile>` ein.

- **Kopfzeile:** Navigation als Liste im Markup, aktiver Punkt über `request()->routeIs()`.
  Untermenü und Menü auf schmalen Geräten laufen über `<details>` – aufklappbar ohne eine Zeile
  JavaScript, von Haus aus per Tastatur bedienbar und für Screenreader korrekt ausgezeichnet.
- **JavaScript** gibt es fast keins: `resources/js/app.js` enthält ausschließlich das Nachladen
  der Einbettungen auf Klick. Es gibt **kein Framework, kein Alpine, kein jQuery**. Neue
  Interaktion zuerst mit HTML und CSS versuchen (`<details>`, `:has()`, `:target`,
  scroll-driven animations); JavaScript nur, wenn es ohne wirklich nicht geht, und dann so, dass
  die Seite ohne JS benutzbar bleibt.

### Inhalte kommen aus der Datenbank
`/admin` (Filament) ist die Redaktionsschicht. Das Dashboard zeigt Kennzahlen und darunter,
was noch offen ist – bewusst nur Punkte, die sich in der Redaktion selbst erledigen lassen.
`PostForm` und `ProjectForm` sind der Maßstab für neue Resources: deutsche Beschriftungen,
Hilfetexte an allem, was Erklärung braucht, Abschnitte statt einer Feldliste. **Alles, was auf der Seite steht, soll dort
pflegbar sein** – das ist eine ausdrückliche Anforderung, kein Nebenziel. Neue sichtbare Texte
gehören deshalb nicht fest ins Blade, sondern in ein Modell mit Filament-Resource.

| Tabelle | Modell | Inhalt |
|---|---|---|
| `posts` + `post_links` + `products` | `Post` | Blogbeiträge. `products` ist seit dem
  Ausdünnen leer – die Shop-Beiträge sind weg, die Tabelle bleibt für den Fall, dass wieder
  etwas verkauft wird |
| `categories` | `Category` | Blog-Kategorien inkl. Badge-Farben (`color`, `text_color`) |
| `projects` | `Project` | Referenzen, `is_featured` steuert die Startseite |
| `service_categories` + `services` | `Service` | Leistungen und Preise |
| `reviews` | `Review` | Kundenstimmen |
| `team_members` | `TeamMember` | Die Personen auf `/team` |
| `notices` | `Notice` | Hinweise für Aktionen und Feiertage, `<x-hinweis>` |
| `locations` + `location_project` | `Location` | Standortseiten `/webdesign-{slug}` (NID-87) |

**Eigene Seiten und Demos (Dezember 2026).** Eine Leistungsgruppe mit `page_active` und Text
bekommt eine eigene Seite unter `/leistungen/{slug}` (NID-86); `ServiceCategory::adresse()`
entscheidet, ob Verweise dorthin oder zum Abschnitt der Preisliste gehen. Standorte nur für
Orte mit echtem Bezug – kein `LocalBusiness` außerhalb von Ibbenbüren. Unter `/demo/…` stehen
drei erfundene Betriebe je Website-Paket (NID-85): eigenes `resources/css/demo.css`, Texte im
Blade (Muster, keine Inhalte), noindex, `services.demo_url` verlinkt sie.

Badge-Farben stehen jetzt **als Spalte am Datensatz**, nicht mehr als `.cat-…`-CSS-Regel pro
Kategorie. Eine neue Kategorie braucht deshalb keine CSS-Änderung mehr.

### Kundenstimmen
Zwei Scopes mit unterschiedlichem Zweck:

- `Review::visible()` – alle sichtbaren, nach `position`. Grundlage für die **Gesamtbewertung**
  im Schema.org-Block.
- `Review::vorzeigbar()` – zusätzlich nur die **mit Text**, Sortierung entfernt. Grundlage für
  die **Anzeige**.

Die Startseite zeigt vier davon in zufälliger Reihenfolge (`inRandomOrder()`). Zwei Gründe: es
werden laufend mehr, und alle untereinander ließen die Seite endlos wachsen, während jede
Besucherin trotzdem immer dieselben sähe. **Die Zufallsauswahl darf nie in die
`aggregateRating` einfließen** – eine `reviewCount`, die bei jedem Aufruf schwankt, ist für
Suchmaschinen ein Warnzeichen. Deshalb bekommt die View beides: `$stimmen` (Auswahl) und
`$stimmenGesamt` (alle).

Bewertungen ohne Text sind normal – bei Google vergibt man oft nur Sterne. Sie zählen für den
Schnitt, erscheinen aber nicht als leere Kachel.

### Gestaltung

Design-Tokens stehen als Custom Properties im `@theme`-Block von `resources/css/app.css` und
werden daraus zu Tailwind-Klassen (`bg-flaeche`, `text-akzent`, `border-linie`). **Farben immer
über diese Tokens, nie hart kodiert** – auch nicht als `rgba()` im Markup.

```
--color-flaeche  #0d1117    Grundfläche      --color-text        #f9fafb
--color-flaeche-2 #111827   abgesetzt        --color-text-leise  #9ca3af
--color-karte    #1a1f27    Kacheln          --color-akzent      #00bcd4
--color-fuss     #0b0f14    Fußzeile         --color-akzent-hell #02c8e3
                                             --color-linie       rgba(255,255,255,.1)
```

Schriften werden über `laravel-vite-plugin/fonts` von Bunny **beim Bauen heruntergeladen und
selbst ausgeliefert** – kein Google-Fonts-Aufruf, eine Fremdverbindung weniger, ein Absatz
weniger in der Datenschutzerklärung. Neue Schnitte in `vite.config.js` ergänzen, nicht per
`<link>` ins Layout.

**Keine Emojis.** Sie werden von jedem Betriebssystem anders gezeichnet – ausgerechnet das
einzige durchgehend farbige Element der Seite wäre damit das, über das wir keine Kontrolle
haben. Stattdessen `<x-symbol name="chip" />`: Strichzeichnungen, die die Textfarbe erben.
Neue Symbole kommen in die Liste in `app/Support/Symbole.php`, keine Icon-Bibliothek – dort und
nicht im Blade, weil die Redaktion dieselben Namen zur Auswahl braucht. `services.icon` trägt
seit September 2026 Symbolnamen statt Emojis, das Feld in Filament ist eine Auswahl.
Einzelne Emojis sind geduldet, wo sie zu jemandes eigenen Worten gehören – etwa in einer
zitierten Kundenstimme oder einem persönlichen Satz im Blog („angeschrieben 😊").

Die Blogbeiträge sind danach einmal durchgegangen worden: aus Titeln, Teasern und
Zwischenüberschriften ist alles raus, `👉`- und `➡️`-Zeilen sind zu echten Markdown-Listen
geworden. Stehen geblieben sind zwölf Emojis in eigenen Sätzen. Für neue Beiträge gilt
dieselbe Trennung: **Dekoration nein, Stimme ja.** Ein Titel bekommt nie eines – er landet in
`<title>`, Open Graph und im Google-Snippet.

**Barrierefreiheit ist gesetzt, nicht optional:** `prefers-reduced-motion` schaltet in
`app.css` global Animationen und weiches Scrollen ab, es gibt einen Sprunglink, einen sichtbaren
Fokusrahmen und `aria-current` in der Navigation. Neue Bewegung muss sich in diese Regel fügen.

### SEO
`<x-seo>` rendert Titel, Description, Canonical, Open Graph, Twitter Card und JSON-LD
**serverseitig**. Das war der Kern des Umbaus: Crawler von WhatsApp, LinkedIn und Facebook führen
kein JavaScript aus, jeder geteilte Blogbeitrag zeigte deshalb früher „Blog – nils-digital" ohne
Bild.

Jede Seite übergibt `titel`, `beschreibung` und bei Bedarf `bild`, `typ` und `jsonld` an das
Layout. `sitemap.xml` und `robots.txt` erzeugt der `SitemapController` aus der Datenbank – nichts
davon wird von Hand gepflegt.

Alte Adressen leiten in `routes/web.php` per 301 auf ihr **Endziel**, nie über eine
Zwischenstation; `UmzugTest` geht die Liste aus `database/legacy/url-map.csv` vollständig durch.

### Bilder und Videos im Beitragstext
Seit NID-49 (November 2026) gibt es im Text nur eine Schreibweise für beides:
`![Beschreibung](adresse "Bildunterschrift")` auf eigener Zeile. `MedienRenderer` macht daraus
eine `<figure>`, die Adresse entscheidet die Art (`App\Support\Medium`): Bild, eigene
MP4/WebM-Datei als `<video>` (Seitenverhältnis kommt aus der Datei, hochkant passt also von
selbst) oder YouTube als `<x-einbettung>` über `youtube-nocookie.com`, erst auf Klick. Shorts und
Links mit `#hochkant` stehen schmal. Der Büroklammer-Knopf im Editor lädt hoch,
`MedienAblage` verkleinert Fotos auf 1600 px und vergibt lesbare Namen.

**Uploads gehören nach `public/medien/`, nie nach `public/uploads/`.** `uploads/` ist auf dem
Server ein Docker-Volume und überdeckt, was das Repo dort mitbringt – eine lokal hochgeladene
und gepushte Datei käme nie an. `nd:inhalt-ausgeben` warnt vor beidem: fehlenden Dateien (auch
im Text) und Pfaden unter `uploads/`.

### Entwürfe von Sunny (Schnittstelle)
Sunny (Assistentin, Hermes Agent auf dem VPS) legt über n8n **Beitragsentwürfe** an –
veröffentlicht wird nur in `/admin`. `routes/api.php`, `SunnyBeitragController`, Token-Prüfung in
`SunnyToken` (`hash_equals`, leerer Token = zu), 30 Aufrufe je Minute.

| Methode | Pfad | Felder / Filter |
|---|---|---|
| `GET` | `/api/sunny/kategorien` | – → `id`, `slug`, `name` |
| `GET` | `/api/sunny/beitraege` | `status=draft\|published`, `limit` (1–100, Vorgabe 20) |
| `POST` | `/api/sunny/beitraege` | `title`*, `teaser`*, `content`* (Markdown), `category_id`, `hero_image_url` |
| `PATCH` | `/api/sunny/beitraege/{id}` | dieselben, alle optional – **nur solange `status = draft`**, sonst 403 |

Antwort: `id`, `slug`, `title`, `status`, `category_id`, `published_at`, `url` (nur
veröffentlicht), `vorschau_url`, `vorschau_gueltig_bis`. `status`, `published_at`, `slug` und
`hero_image` im Aufruf werden mit 422 abgewiesen; Löschen und Veröffentlichen gibt es nicht.

- **Vorschau ohne Anmeldung:** `blog.vorschau.link` (`/vorschau/link/{id}`), relativ signiert,
  7 Tage gültig, `noindex`. Relativ, weil n8n über das Docker-Netz aufruft – die Links bauen
  sich deshalb immer aus `APP_URL`, nie aus dem aufgerufenen Host.
- **Beitragsbild:** wird vom Server geholt (nur öffentliche http(s)-Adressen, keine
  Weiterleitungen, max. 10 MB, JPEG/PNG/WebP/GIF) und über `MedienAblage` nach
  **`uploads/blog/`** gelegt – ausnahmsweise, denn es entsteht auf dem Server, und dort
  überlebt nur das Volume. `nd:inhalt-ausgeben` meldet solche Pfade lokal als Warnung; für
  Sunnys Entwürfe ist das richtig so.
- **Achtung beim Einlesen:** Sunnys Entwürfe gibt es nur in der Server-Datenbank.
  `nd:inhalt-einlesen` ersetzt `posts` vollständig. Seit NID-83 hält der Befehl deshalb an,
  wenn auf dem Ziel Entwürfe liegen, die die Datei nicht kennt (Abgleich über `id` **und**
  `slug`) – auch mit `--force`. Weiter geht es erst, wenn sie lokal nachgezogen sind, oder mit
  `--entwuerfe-verwerfen`. Was `posts` gar nicht braucht, geht ohne: `--nur=service_categories,services,project_service_category`
  ersetzt nur diese Tabellen. Elterntabellen gehen nur mit ihren Kindern
  (`App\Support\Inhalt::ABHAENGIG`), also `categories` nur zusammen mit `posts`.
- **Token:** `BLOG_API_TOKEN` in `/docker/nils-digital-web/deploy/.env`, die Compose-Datei
  reicht ihn durch. Danach `docker compose up -d` im Deploy-Ordner.

```bash
curl -s -X POST http://nils-digital-web/api/sunny/beitraege \
  -H "Authorization: Bearer $BLOG_API_TOKEN" -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"title":"Titel","teaser":"Kurzfassung","content":"Text in **Markdown**","category_id":3}'
```

### Formulare und Einbettungen
- **Kontaktformular** → `KontaktController` + `KontaktRequest`, versendet `KontaktAnfrage`
  (an Nils) und `KontaktBestaetigung` (an die Absenderin) über Laravels Mailer.
- **Projektanfrage** (Google Forms) und **Termine** (Google Calendar) sind Einbettungen.
  `<x-einbettung>` zeigt zunächst nur eine Vorschau; der iframe entsteht erst auf Klick, weil
  Google sonst schon beim Seitenaufruf Cookies setzt und die IP überträgt. Ohne JavaScript bleibt
  die Vorschau samt Link zum Anbieter stehen.
- Der frühere Spreadshop-Shop und die SunnyCam-Seite wurden **nicht** neu gebaut; ihre alten
  Adressen leiten auf die Startseite.

### Betrieb
`deploy/` enthält Dockerfile, Compose-Datei, `entrypoint.sh` und `deploy.sh`. Push auf `main`
löst `.github/workflows/deploy.yml` aus: Tests gegen PostgreSQL, dann über SSH das Skript auf dem
VPS. Der hinterlegte Schlüssel ist per erzwungenem Kommando auf genau dieses Skript festgenagelt –
eine Shell bekommt man damit nicht.

Zwei Fallstricke sind dort schon gelöst und sollten nicht „vereinfacht" werden:
`deploy.sh` kapselt seinen gesamten Ablauf in eine Funktion, weil `git reset --hard` das Skript
**während des Laufs überschreibt** und Bash Dateien nach Byte-Position nachliest. Und die
GitHub-Action versucht die SSH-Verbindung dreimal mit wachsender Pause, weil Hostinger wechselnde
Runner-Adressen gelegentlich abweist.

Traefik terminiert TLS und setzt für die Vorschau den `noindex`-Header (`ndweb-noindex@docker`).
Beim Domain-Umzug muss dieser Header weg – die `robots.txt` allein regelt das nicht.

## Arbeitsweise in diesem Repo

- Bestehende Dateien zuerst analysieren, dann Bericht geben.
- **Es gibt Git** – anders als früher. Änderungen sind rücknehmbar, Commits auf Deutsch,
  Betreffzeile ohne Präfix, im Rumpf das *Warum* statt des *Was*.
- Push auf `main` deployt sofort auf die Vorschau. Nichts pushen, was nicht laufen soll.
- `.env` und die Zugangsdaten darin niemals in Ausgaben, Commits oder Uploads streuen.
- Vor größeren Umbauten Freigabe abwarten.

## Offene Punkte

- **Domain-Umzug** `nils-digital.de` von Strato auf den VPS – der letzte große Schritt.
  Dabei `noindex` entfernen und die Sitemap bei Google einreichen.
- **Startseiten-Hero** hat noch kein Motiv, nur einen Farbverlauf als Platzhalter.
- **Startseiten-Texte** (Hero, „Was wir machen", Schlussabschnitt) stehen noch fest im Blade und
  müssen in die Redaktion wandern. Die Teamseite ist diesen Weg schon gegangen – ihre Migration
  taugt als Muster, weil sie die bestehenden Inhalte gleich mitnimmt.
- **Neuigkeiten aus dem Ticketsystem auf `/admin`.** Es läuft als eigene Anwendung auf
  `intern.nils-digital.de` und teilt weder Datenbank noch Sitzung – dafür braucht es dort eine
  Schnittstelle, hier einen Zugang und einen Zwischenspeicher, damit das Dashboard nicht bei
  jedem Aufruf auf einen fremden Server wartet. Bis dahin verlinkt das Widget nur.
- **Richtungswechsel der Inhalte.** Das Werkzeug steht seit September 2026:
  `nd:inhalt-ausgeben` schreibt alle Inhaltstabellen nach `database/inhalt/inhalt.json`,
  `nd:inhalt-einlesen` ersetzt sie damit auf dem Ziel – im Transaktionsrahmen, mit Sicherung
  des vorherigen Stands und mit Nachziehen der PostgreSQL-Sequenzen. Der Weg lokal → Server ist
  damit wiederholbar; die Datei reist über das Repo, weil der Deploy-Schlüssel auf `deploy.sh`
  festgenagelt ist und kein `scp` zulässt. **Zugänge gehen nie mit** – `users` steht in
  `App\Support\Inhalt::NICHT_UEBERTRAGEN`, weil lokal der Seeder-Vorgabewert darin liegt.
  Offen ist nur noch der Wechsel selbst: sobald Startseiten-Texte, Fallstudien und
  Kundenstimmen stehen, wird der Server die Wahrheit und es braucht den Rückweg.
- **Verteilung über n8n.** Der RSS-Feed (`/blog/feed`) ist fertig und korrekt ausgeliefert –
  er ist die Steckdose, an der die Automatisierung später hängt. n8n läuft bereits auf
  demselben VPS (eigene Container `n8n-n8n-1`, `n8n-postgres-1`, `n8n-traefik-1`), ist aber
  nicht angebunden. Geplant: RSS-Trigger auf den Feed, daraus Beiträge für LinkedIn und
  Instagram, später Newsletter. **Erst nach dem Domain-Umzug einrichten** – der Feed nennt
  heute `neu.nils-digital.de`, jeder automatische Beitrag verlinkte sonst die `noindex`-Vorschau.
  Eigenes Thema, eigene Anwendung, kein Nebenbei.
- `legacy/` kann raus, sobald der Import endgültig abgeschlossen ist.
