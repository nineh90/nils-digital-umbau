@props([
    'projekte',
])

{{--
    Smartphone mit der mobilen Ansicht eines Projekts.

    Das Gegenstück zum Laptop im Hero und zum Browserfenster auf den
    Projekt-Bühnen: dasselbe Projekt, einmal groß und einmal in der Hand.
    Zusammen zeigen sie, dass die Seite auf jedem Gerät funktioniert – das
    doppelte Projekt ist hier Absicht.

    Rahmen, Kamera-Insel und Ecken stehen in Container-Einheiten (cqw), also
    im Verhältnis zur Breite des Telefons. Dadurch sieht es als kleines
    Beiwerk neben dem Laptop genauso aus wie bildschirmfüllend im Flug auf
    dem Handy, ohne dass jemand Größen umrechnen muss. Gestaltung in app.css
    unter „Gerätepaar".

    Mit mehreren Projekten blättert es wie der Laptop – dieselbe Reihenfolge,
    derselbe Takt, und deshalb immer im Gleichschritt mit ihm.

    Bevorzugt der Handy-Screenshot; fehlt er, steht der obere Teil des
    Desktop-Screenshots da, damit das Telefon nie leer ist.

    aria-hidden bleibt: für Screenreader wäre das dasselbe Projekt ein
    zweites Mal. Der Alt-Text steht trotzdem da – für Suchmaschinen und für
    den Fall, dass das Bild nicht lädt (NID-77).
--}}

@php
    $anzahl = $projekte->count();
@endphp

<figure {{ $attributes->merge(['class' => 'handyfenster']) }} aria-hidden="true">
    <div class="heldenstapel heldenstapel--{{ $anzahl }} h-full"
         style="--takt: 5s; --anzahl: {{ $anzahl }}">
        @foreach ($projekte->values() as $i => $projekt)
            <div class="heldenstapel__blatt handyfenster__blatt" style="--stelle: {{ $i }}">
                <img src="/{{ ltrim($projekt->image_mobile ?: $projekt->image, '/') }}"
                     alt="Mobilansicht: {{ $projekt->title }}"
                     loading="lazy"
                     decoding="async"
                     class="handyfenster__bild">
            </div>
        @endforeach
    </div>

    <span class="handyfenster__insel"></span>
    <span class="handyfenster__rahmen"></span>
    <span class="handyfenster__schleier"></span>
</figure>
