@php
    $bereiche = [
        ['chip', 'KI-Automatisierung', 'Wiederkehrende Prozesse laufen von selbst. Formulare, E-Mails, Datenübertragungen – damit ihr euch um euer Kerngeschäft kümmern könnt.'],
        ['globus', 'Web- & App-Entwicklung', 'Websites und individuelle Anwendungen: schnell, auf jedem Gerät benutzbar und von Anfang an für die Suche gebaut.'],
        ['ziel', 'Individuelle Lösungen', 'Keine Stangenware. Was ihr bekommt, ist auf euren Betrieb zugeschnitten – und ihr arbeitet direkt mit uns.'],
    ];

    $jsonld = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'Nils-Digital',
        'url' => url('/'),
        'email' => 'info@nils-digital.de',
        'description' => 'KI-Automatisierung, Webentwicklung und individuelle App-Entwicklung für kleine Unternehmen und Selbstständige.',
        'founder' => ['@type' => 'Person', 'name' => 'Nils Nehring'],
        'areaServed' => collect(['Deutschland', 'Münster', 'Osnabrück', 'Ibbenbüren', 'Lengerich', 'Ladbergen'])
            ->map(fn ($o) => ['@type' => 'Place', 'name' => $o])->all(),
        'serviceType' => ['Webdesign', 'Webentwicklung', 'App-Entwicklung', 'KI-Automatisierung'],
        'priceRange' => 'ab 199 €',
    ];

    /*
     * Die Bewertung zählt alle sichtbaren Stimmen, nicht nur die vier gerade
     * gezeigten – sonst schwankte reviewCount bei jedem Aufruf.
     */
    if ($stimmenGesamt->isNotEmpty()) {
        $jsonld['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => round($stimmenGesamt->avg('rating'), 1),
            'reviewCount' => $stimmenGesamt->count(),
        ];
    }
@endphp

<x-layouts.oeffentlich
    titel="Nils-Digital – KI-Automatisierung, Webentwicklung & Apps"
    beschreibung="KI-Automatisierung, Webentwicklung und individuelle Apps für kleine Unternehmen und Selbstständige – deutschlandweit und im Raum Münster, Osnabrück und Ibbenbüren."
    :jsonld="$jsonld">

    {{--
        Hero: Flug in die Website.

        Rechts stehen echte Projekt-Screenshots in Browser-Rahmen statt eines
        Stockfotos. Das ist der stärkste Inhalt, den die Startseite hat: wer
        hier landet, fragt sich "kann der bauen, was ich brauche?" – und ein
        laufendes Kundenprojekt beantwortet das besser als jedes Motiv.

        Auf großen Bildschirmen bleibt die Bühne beim Scrollen stehen, und man
        fliegt in das Fenster hinein, bis die Kundenseite den ganzen Bildschirm
        füllt. Direkt darunter beginnen die Projekte. Wie das geht und wann es
        nicht greift, steht in app.css unter „Flug in die Website"; ohne
        Unterstützung ist der Hero einfach eine Bildschirmhöhe mit Text und
        Fenster.

        Auf dem Handy gibt es keinen Flug: dort steht ein Fenster unter dem
        Text, wie bisher.
    --}}
    <section class="flug relative border-b border-linie">
        <div class="flug__buehne relative overflow-clip">

            {{-- Zusätzlicher Lichtschein nur hier. Die durchlaufende
                 Hintergrundebene liegt bewusst schwächer; der Hero darf heller
                 sein, weil danach nichts mehr um Aufmerksamkeit konkurriert. --}}
            <div aria-hidden="true"
                 class="absolute inset-0 bg-[radial-gradient(ellipse_at_70%_20%,rgba(0,188,212,0.13),transparent_60%)]"></div>

            <div class="flug__inhalt relative mx-auto max-w-6xl px-5 py-20 sm:py-24">
                {{-- Der Hero trägt bewusst kein data-auftritt.

                     Alles über der Falz muss sofort dastehen: wer die Seite
                     öffnet, soll lesen können, nicht auf eine Animation warten.
                     Und liefe das Skript einmal nicht, wäre ausgerechnet das
                     Erste, was jemand sieht, eine leere Fläche. Eingeblendet
                     wird erst, was beim Scrollen dazukommt. --}}
                {{-- Auf dem Handy steht die Spalte allein und mittig: drei
                     linksbündige Blöcke über zentrierten Schaltflächen hängen
                     sonst an einer Kante, die darunter nichts mehr aufgreift.
                     Ab sm läuft die Spalte neben oder über dem Projektfenster
                     und wird wieder linksbündig. --}}
                <div class="flug__text text-center sm:text-left">
                    {{-- Die Zeile über dem Spruch gehört zur Überschrift, damit
                         die H1 sagt, was wir machen – der Spruch allein enthält
                         kein Wort, nach dem jemand sucht (NID-77). Optisch
                         bleibt sie die kleine Zeile darüber.

                         Zwei Gruppen statt eines durchlaufenden Satzes: auf
                         schmalen Geräten liegt der einzige mögliche Umbruch
                         zwischen den beiden Hälften, auf breiten Geräten
                         passen sie in eine Zeile.

                         Den Spruch darunter wortweise, damit sich die
                         Überschrift aufbaut statt umzuschalten. Jedes Wort
                         braucht dafür inline-block: auf einem reinen
                         Inline-Element greift translate nicht. Ausgeschrieben
                         und nicht in der Schleife zerlegt – der Zeilenumbruch
                         nach „Lösungen," ist gesetzt und nicht gerechnet, und
                         das Akzentwort trägt eine eigene Farbe. --}}
                    <h1>
                        <span class="heroauftritt block font-mono text-xs font-normal leading-normal tracking-[0.2em] text-akzent uppercase">
                            <span class="inline-block">Webentwicklung, Apps</span>
                            <span class="inline-block">&amp; KI-Automatisierung</span>
                        </span>
                        <span class="mt-5 block text-4xl leading-[1.08] sm:text-5xl lg:text-6xl">
                            <span class="heroauftritt inline-block" style="--stufe: 1">Digitale</span>
                            <span class="heroauftritt inline-block" style="--stufe: 2">Lösungen,</span><br>
                            <span class="heroauftritt inline-block" style="--stufe: 3">die</span>
                            <span class="heroauftritt inline-block" style="--stufe: 4">für</span>
                            <span class="heroauftritt inline-block" style="--stufe: 5">euch</span>
                            <span class="heroauftritt inline-block text-akzent" style="--stufe: 6">arbeiten</span>
                        </span>
                    </h1>

                    <p class="heroauftritt mx-auto mt-6 max-w-lg text-lg leading-relaxed text-text-leise sm:mx-0"
                       style="--stufe: 7">
                        Für Unternehmen und Selbstständige in Ibbenbüren, Münster,
                        Osnabrück und deutschlandweit. Ihr arbeitet direkt mit uns – feste Ansprechpartner, kurze Wege,
                        kein anonymes Support-Team.
                    </p>

                    {{-- Ab hier mittig, solange die Spalte die ganze Breite
                         einnimmt: nebeneinander passen die beiden Schaltflächen
                         auf dem Handy nicht, und untereinander linksbündig
                         hängen sie an einer Kante, die sonst niemand hat. --}}
                    <div class="heroauftritt mt-9 flex flex-wrap justify-center gap-3 sm:justify-start"
                         style="--stufe: 8">
                        <a href="{{ route('kontakt') }}"
                           class="rounded-lg bg-akzent px-6 py-3 font-medium text-flaeche transition-all hover:bg-akzent-hell hover:shadow-lg hover:shadow-akzent/25">
                            Kostenlos anfragen
                        </a>
                        <a href="{{ route('leistungen') }}"
                           class="rounded-lg border border-linie px-6 py-3 transition-colors hover:border-akzent hover:text-akzent">
                            Leistungen ansehen
                        </a>
                    </div>

                    {{-- Vertrauenszeile aus echten Zahlen. Steht bewusst direkt
                         unter den Schaltflächen: genau dort entscheidet sich,
                         ob jemand klickt. --}}
                    @if ($stimmenGesamt->isNotEmpty())
                        <div class="heroauftritt mt-8 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-sm sm:justify-start"
                             style="--stufe: 9">
                            <span class="text-akzent" aria-hidden="true">{{ str_repeat('★', 5) }}</span>
                            <span class="font-mono text-text-leise">
                                {{ number_format($stimmenGesamt->avg('rating'), 1, ',', '') }}/5
                            </span>
                            <span class="text-text-leise">
                                aus {{ $stimmenGesamt->count() }}
                                {{ $stimmenGesamt->count() === 1 ? 'Bewertung' : 'Bewertungen' }}
                            </span>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Gerätepaar: dasselbe Projekt auf dem Laptop und auf dem
                 Smartphone, beide blättern im Gleichschritt. Wer am Rechner
                 ist, fliegt in den Laptop, wer am Handy ist, ins Smartphone –
                 jeweils in das Bild, das zu seinem Bildschirm passt. Das
                 andere Gerät fliegt dabei aus dem Bild. --}}
            @if ($heldenprojekte->isNotEmpty())
                <div class="flug__geraete">
                    <div class="flug__geraete-buehne">
                        <span aria-hidden="true" class="geraet-tisch"></span>
                        <x-flugfenster :projekte="$heldenprojekte" sofort class="flugfenster--laptop" />
                        <span aria-hidden="true" class="laptop-unterteil">
                            <span class="laptop-unterteil__tasten"></span>
                            <span class="laptop-unterteil__feld"></span>
                        </span>
                        <x-handyfenster :projekte="$heldenprojekte" />
                    </div>
                </div>
            @endif

        </div>
    </section>

    @if ($projekte->isNotEmpty())
        {{--
            Referenzen als Bühnen.

            Steht direkt unter dem Hero: man ist gerade in eine Kundenseite
            hineingeflogen, und hier geht es mit den Projekten weiter. Jedes
            hervorgehobene Projekt bekommt fast eine Bildschirmhöhe; auf großen
            Bildschirmen schiebt sich beim Scrollen das nächste über das
            vorige, das dabei zurücktritt (app.css, „Projekt-Bühnen").

            Welche Projekte hier stehen, entscheidet die Redaktion über
            is_featured und position – keine Zufallsauswahl: wer Referenzen
            liest, prüft Bandbreite, und Suchmaschinen sollen bei jedem Besuch
            dieselbe Seite sehen. Das Wechselnde steht oben im Hero.

            Es gibt keine Beschriftung wie „Projekt ansehen": die ganze Bühne
            ist der Link, der Titel trägt ihn, und der Pfeil zeigt es an. So
            steht hier nichts, was nicht aus der Redaktion kommt.
        --}}
        <section class="border-b border-linie py-20 sm:py-24" aria-labelledby="referenzen">
            <div class="mx-auto max-w-6xl px-5">
                <div class="flex flex-wrap items-end justify-between gap-4" data-auftritt="0">
                    <div>
                        <p class="font-mono text-xs tracking-[0.2em] text-akzent uppercase">Referenzen</p>
                        <h2 id="referenzen" class="mt-3 text-2xl sm:text-3xl">Unsere Projekte</h2>
                    </div>
                    <a href="{{ route('projekte') }}"
                       class="group inline-flex items-center gap-2 text-akzent hover:underline">
                        Alle {{ $projekteGesamt }} Projekte ansehen
                        <x-symbol name="pfeil-rechts" klasse="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </a>
                </div>

                <ol class="buehnen mt-12" style="--anzahl: {{ $projekte->count() }}">
                    @foreach ($projekte as $i => $projekt)
                        <li class="buehne" style="--stelle: {{ $i }}" data-auftritt="0">
                            <article class="buehne__karte group">
                                @if ($projekt->image)
                                    <div class="buehne__bild">
                                        <x-projektfenster :projekt="$projekt" />
                                        @if ($projekt->image_mobile)
                                            <x-handyfenster :projekte="collect([$projekt])" class="handyfenster--buehne" />
                                        @endif
                                    </div>
                                @endif

                                <div class="buehne__text">
                                    @if ($projekt->type)
                                        <p class="mb-4 font-mono text-xs tracking-[0.2em] text-akzent uppercase">
                                            {{ $projekt->type }}
                                        </p>
                                    @endif

                                    <h3 class=" text-3xl leading-tight lg:text-4xl">
                                        <a href="{{ route('projekte.show', $projekt) }}"
                                           class="transition-colors group-hover:text-akzent">
                                            <span class="absolute inset-0 z-10"></span>
                                            {{ $projekt->title }}
                                        </a>
                                    </h3>

                                    <p class="mt-4 line-clamp-5 leading-relaxed text-text-leise">
                                        {{ $projekt->description }}
                                    </p>

                                    @if ($projekt->tags)
                                        <div class="mt-6 flex flex-wrap gap-1.5">
                                            @foreach (array_slice($projekt->tags, 0, 4) as $tag)
                                                <span class="rounded border border-linie px-2 py-0.5 text-xs text-text-leise">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <span aria-hidden="true"
                                          class="mt-8 inline-flex h-12 w-12 items-center justify-center rounded-full border border-linie text-akzent transition-all duration-300 group-hover:translate-x-1 group-hover:border-akzent group-hover:bg-akzent group-hover:text-flaeche">
                                        <x-symbol name="pfeil-rechts" klasse="h-5 w-5" />
                                    </span>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    <div class="mx-auto max-w-6xl px-5">

        <section class="py-20 sm:py-24" aria-labelledby="bereiche">
            <div data-auftritt="0">
                <p class="font-mono text-xs tracking-[0.2em] text-akzent uppercase">Leistungen</p>
                <h2 id="bereiche" class="mt-3 text-2xl sm:text-3xl">Was wir machen</h2>
                <p class="mt-3 max-w-2xl text-text-leise">
                    Drei Bereiche, alles aus einer Hand.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-3">
                @foreach ($bereiche as $i => [$symbol, $titel, $text])
                    <article data-auftritt="{{ $i }}"
                             class="group rounded-2xl border border-linie bg-karte/70 p-6 transition-all duration-300 hover:-translate-y-1 hover:border-akzent/40 hover:bg-karte hover:shadow-xl hover:shadow-black/30">
                        <span class="inline-flex rounded-xl border border-linie bg-flaeche-2 p-3 text-akzent transition-colors group-hover:border-akzent/40">
                            <x-symbol :name="$symbol" zeichnen />
                        </span>
                        <h3 class="mt-4 text-lg">{{ $titel }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-text-leise">{{ $text }}</p>
                    </article>
                @endforeach
            </div>

            <a href="{{ route('leistungen') }}"
               class="group mt-8 inline-flex items-center gap-2 text-akzent hover:underline">
                Alle Leistungen und Preise
                <x-symbol name="pfeil-rechts" klasse="h-4 w-4 transition-transform group-hover:translate-x-1" />
            </a>
        </section>


        @if ($stimmen->isNotEmpty())
            <section class="border-t border-linie py-20 sm:py-24" aria-labelledby="stimmen">
                <div data-auftritt="0">
                    <p class="font-mono text-xs tracking-[0.2em] text-akzent uppercase">Kundenstimmen</p>
                    <h2 id="stimmen" class="mt-3 text-2xl sm:text-3xl">Was Kunden sagen</h2>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    @foreach ($stimmen as $i => $stimme)
                        <figure data-auftritt="{{ $i }}"
                                class="relative flex flex-col rounded-2xl border border-linie bg-karte/70 p-6 transition-colors hover:border-akzent/30">
                            @if ($stimme->rating)
                                <p class="text-akzent" aria-label="{{ $stimme->rating }} von 5 Sternen">
                                    <span aria-hidden="true">{{ str_repeat('★', $stimme->rating) }}</span>
                                </p>
                            @endif

                            <blockquote class="mt-3 flex-1 leading-relaxed text-text-leise">
                                {{ $stimme->text }}
                            </blockquote>

                            <figcaption class="mt-5 flex flex-wrap items-center gap-x-2 border-t border-linie pt-4 text-sm">
                                <span class="font-medium">{{ $stimme->name }}</span>
                                @if ($stimme->project)
                                    <span class="font-mono text-xs text-text-leise">{{ $stimme->project }}</span>
                                @endif
                                @if ($stimme->source)
                                    <span class="ml-auto font-mono text-xs text-text-leise">via {{ $stimme->source }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($beitraege->isNotEmpty())
            <section class="border-t border-linie py-20 sm:py-24" aria-labelledby="aktuelles">
                <div class="flex flex-wrap items-end justify-between gap-4" data-auftritt="0">
                    <div>
                        <p class="font-mono text-xs tracking-[0.2em] text-akzent uppercase">Blog</p>
                        <h2 id="aktuelles" class="mt-3 text-2xl sm:text-3xl">Aus der Werkstatt</h2>
                    </div>
                    <a href="{{ route('blog.index') }}"
                       class="group inline-flex items-center gap-2 text-akzent hover:underline">
                        Alle Beiträge
                        <x-symbol name="pfeil-rechts" klasse="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($beitraege as $i => $beitrag)
                        <div data-auftritt="{{ $i }}">
                            <x-beitragskachel :beitrag="$beitrag" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="border-t border-linie py-20 sm:py-24">
            {{-- Der Lichtschein wächst beim Hereinscrollen, zwei weitere
                 Lichter ziehen sich von den Seiten zur Mitte und sammeln sich
                 hinter der Überschrift. Alles in app.css unter
                 „Schlussabschnitt sammelt das Licht"; ohne Unterstützung
                 bleiben die beiden Lichter verborgen und der Kasten steht wie
                 bisher. --}}
            <div data-auftritt="0"
                 class="schluss relative overflow-hidden rounded-2xl border border-akzent/25 bg-flaeche-2/80 p-10 text-center sm:p-14">
                <div aria-hidden="true"
                     class="schluss__schein absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(0,188,212,0.14),transparent_65%)]"></div>
                <div aria-hidden="true" class="schluss__licht schluss__licht--links"></div>
                <div aria-hidden="true" class="schluss__licht schluss__licht--rechts"></div>

                <div class="relative">
                    <h2 class="text-2xl sm:text-3xl">Erzählt uns von eurem Vorhaben</h2>
                    <p class="mx-auto mt-4 max-w-xl leading-relaxed text-text-leise">
                        Ein Gespräch kostet nichts und bringt meist mehr als drei Angebote.
                        Wir sagen euch ehrlich, was geht, was es kostet und was wir nicht machen würden.
                    </p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('kontakt') }}"
                           class="rounded-lg bg-akzent px-6 py-3 font-medium text-flaeche transition-all hover:bg-akzent-hell hover:shadow-lg hover:shadow-akzent/25">
                            Anfrage schreiben
                        </a>
                        <a href="{{ route('termine') }}"
                           class="rounded-lg border border-linie px-6 py-3 transition-colors hover:border-akzent hover:text-akzent">
                            Termin buchen
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>

</x-layouts.oeffentlich>
