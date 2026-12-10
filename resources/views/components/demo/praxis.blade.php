@props(['titel', 'seite', 'leistung' => null, 'beschreibung' => null])

{{-- Rahmen der Pro-Demo: Hausarztpraxis am Stadtpark, fünf Seiten und Blog (NID-85). --}}

@php
    $seiten = ['start' => 'Start', 'praxis' => 'Praxis & Team', 'leistungen' => 'Leistungen', 'aktuelles' => 'Aktuelles', 'kontakt' => 'Kontakt'];
@endphp

<x-layouts.demo :titel="$titel.' – Hausarztpraxis am Stadtpark'" thema="demo-praxis" :leistung="$leistung" :beschreibung="$beschreibung">
    <header class="kopf">
        <div class="breite kopf__innen">
            <a href="{{ route('demo', ['paket' => 'pro']) }}" class="kopf__marke">Hausarztpraxis am Stadtpark</a>
            <nav class="kopf__nav" aria-label="Hauptnavigation">
                <ul>
                    @foreach ($seiten as $schluessel => $name)
                        <li>
                            <a href="{{ route('demo', ['paket' => 'pro', 'seite' => $schluessel === 'start' ? null : $schluessel]) }}"
                               @if ($schluessel === $seite) aria-current="page" @endif>{{ $name }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <main id="inhalt">
        {{ $slot }}
    </main>

    <footer class="fuss">
        <div class="breite raster">
            <div>
                <h3>Hausarztpraxis am Stadtpark</h3>
                <p>Dr. med. Anna Beispiel<br>Fachärztin für Allgemeinmedizin<br>Parkallee 7 · 12345 Musterstadt</p>
            </div>
            <div>
                <h3>Sprechzeiten</h3>
                <p>Mo, Di, Do 8 – 12 und 15 – 18 Uhr<br>Mi, Fr 8 – 12 Uhr</p>
            </div>
            <div>
                <h3>Im Notfall</h3>
                <p>Lebensgefahr: 112<br>Ärztlicher Bereitschaftsdienst: 116 117</p>
            </div>
        </div>
    </footer>
</x-layouts.demo>
