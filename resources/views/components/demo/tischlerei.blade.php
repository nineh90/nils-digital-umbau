@props(['titel', 'seite', 'leistung' => null, 'beschreibung' => null])

{{-- Rahmen der Standard-Demo: Tischlerei Eichholz, drei Seiten (NID-85). --}}

@php
    $seiten = ['start' => 'Start', 'leistungen' => 'Leistungen', 'kontakt' => 'Kontakt'];
@endphp

<x-layouts.demo :titel="$titel.' – Tischlerei Eichholz'" thema="demo-tischlerei" :leistung="$leistung" :beschreibung="$beschreibung">
    <header class="kopf">
        <div class="breite kopf__innen">
            <a href="{{ route('demo', ['paket' => 'standard']) }}" class="kopf__marke">Tischlerei Eichholz</a>
            <nav class="kopf__nav" aria-label="Hauptnavigation">
                <ul>
                    @foreach ($seiten as $schluessel => $name)
                        <li>
                            <a href="{{ route('demo', ['paket' => 'standard', 'seite' => $schluessel === 'start' ? null : $schluessel]) }}"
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
                <h3>Tischlerei Eichholz</h3>
                <p>Meisterbetrieb seit 1987<br>Werkstraße 12 · 12345 Musterstadt</p>
            </div>
            <div>
                <h3>Werkstatt</h3>
                <p>Mo – Fr 7 – 16 Uhr<br>Telefon 01234 567890</p>
            </div>
            <div>
                <h3>Rechtliches</h3>
                <p>Impressum · Datenschutz<br><span style="opacity: .7">auf einer echten Seite verlinkt</span></p>
            </div>
        </div>
    </footer>
</x-layouts.demo>
