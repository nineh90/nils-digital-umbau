@props([
    'projekte',
    'versatz' => 0,
    'sofort' => false,
])

{{--
    Laptop im Hero, in dessen Bildschirm man beim Scrollen hineinfliegt.
    Das Unterteil mit Tastatur steht als eigenes Element daneben, weil es
    nicht mitwächst.

    Verwandt mit <x-projektfenster>, aber für einen anderen Zweck gebaut: dort
    hat das Fenster die Größe seines Inhalts, hier ist es auf großen
    Bildschirmen so groß wie die ganze Bühne und wird für den Ruhezustand nur
    verkleinert. Nur so kann es beim Hineinfliegen über transform auf volle
    Größe wachsen – die Breite selbst zu animieren hieße, bei jedem Bild neu
    zu setzen. Gestaltung und Bewegung in app.css unter „Flug in die Website".

    Jedes Blatt trägt seine eigene Adresszeile, weil sich mit dem Projekt auch
    die Adresse ändert. Geblättert wird wie bisher über .heldenstapel; der
    Versatz verschiebt die Runde, damit zwei Fenster nie dasselbe zeigen.

    Der Versatz dreht die Liste selbst, statt nur die Stellen zu verschieben:
    das erste Blatt im Markup ist dann auch das erste in der Runde. Darauf
    kommt es an, wenn nicht geblättert wird – bei reduzierter Bewegung bleibt
    nur das erste Blatt stehen, und vorher war das in beiden Fenstern
    dasselbe Projekt.
--}}

@php
    $anzahl = $projekte->count();
    $versatz = $anzahl > 0 ? $versatz % $anzahl : 0;
    $reihe = $projekte->slice($versatz)->concat($projekte->take($versatz))->values();
@endphp

<figure {{ $attributes->merge(['class' => 'flugfenster']) }}>
    <div class="heldenstapel heldenstapel--{{ $anzahl }} h-full"
         style="--takt: 5s; --anzahl: {{ $anzahl }}">
        @foreach ($reihe as $i => $projekt)
            @php
                $adresse = preg_replace('#^https?://(www\.)?#', '', rtrim($projekt->link, '/'));
            @endphp

            <div class="heldenstapel__blatt flugfenster__blatt" style="--stelle: {{ $i }}">
                <div class="flugfenster__leiste">
                    <span aria-hidden="true" class="flugfenster__punkte">
                        <span></span><span></span><span></span>
                    </span>
                    <span class="flugfenster__adresse">{{ $adresse }}</span>
                </div>

                {{-- Nur das allererste Bild sofort: es ist das größte Element im
                     ersten Blickfeld. Die übrigen werden erst Sekunden später
                     gebraucht. --}}
                <img src="/{{ ltrim($projekt->image, '/') }}"
                     alt="Screenshot: {{ $projekt->title }}"
                     loading="{{ $sofort && $i === 0 ? 'eager' : 'lazy' }}"
                     @if ($sofort && $i === 0) fetchpriority="high" @endif
                     decoding="async"
                     class="flugfenster__bild">
            </div>
        @endforeach
    </div>

    {{-- Der dunkle Displayrand mit Kamera, über dem Bild wie beim Smartphone:
         so schneidet er das Bild ab, statt es zu verkleinern, und kann im Flug
         einfach ausblenden. --}}
    <span aria-hidden="true" class="flugfenster__rahmen"></span>
    <span aria-hidden="true" class="flugfenster__kamera"></span>

    {{-- Am Ende des Flugs dunkelt die Seite ab und läuft nach unten in die
         Grundfläche aus – der Übergang in die Projekte darunter. --}}
    <div aria-hidden="true" class="flugfenster__schleier"></div>
</figure>
