<x-demo.tischlerei titel="Leistungen" seite="leistungen" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Leistungsseite einer erfundenen Tischlerei.">

    <section class="abschnitt">
        <div class="breite">
            <h1>Was wir bauen</h1>
            <p class="leise" style="max-width: 40rem">Vom ersten Aufmaß bis zur Montage: alles aus einer Hand und aus unserer Werkstatt.</p>

            <div class="raster" style="margin-top: 2.5rem">
                <article class="karte holz-leistung">
                    <img src="/medien/demo/tischlerei-kueche.jpg" alt="Maßgefertigte Küche aus Eiche mit Arbeitsplatte aus Massivholz" width="1600" height="1067" loading="lazy">
                    <div class="karte__text">
                        <h3>Küchen nach Maß</h3>
                        <p>Fronten, Arbeitsplatten und Regale aus Massivholz – passend zu Grundriss, Geräten und Kochgewohnheiten.</p>
                    </div>
                </article>
                <article class="karte holz-leistung">
                    <img src="/medien/demo/tischlerei-treppe.jpg" alt="Holztreppe mit eingebautem Bücherregal darunter" width="1600" height="1067" loading="lazy">
                    <div class="karte__text">
                        <h3>Treppen &amp; Einbauten</h3>
                        <p>Treppen, Einbauschränke und Regale, die den Platz unter der Dachschräge oder der Treppe endlich nutzen.</p>
                    </div>
                </article>
                <article class="karte holz-leistung">
                    <div class="karte__text">
                        <h3>Reparatur &amp; Aufarbeitung</h3>
                        <p>Der Tisch von den Großeltern, die Haustür mit Geschichte: Wir arbeiten auf, was zu schade zum Wegwerfen ist.</p>
                        <h3 style="margin-top: 1.5rem">Fenster &amp; Türen</h3>
                        <p>Holzfenster und Innentüren nach Maß, auch für Altbauten und denkmalgeschützte Häuser.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="abschnitt abschnitt--abgesetzt">
        <div class="breite zweispaltig">
            <div>
                <h2>So läuft ein Auftrag</h2>
                <ol>
                    <li>Ihr meldet euch, wir kommen vorbei und messen auf.</li>
                    <li>Ihr bekommt eine Zeichnung und ein festes Angebot.</li>
                    <li>Wir bauen in der Werkstatt und montieren bei euch.</li>
                </ol>
            </div>
            <div>
                <h2>Referenzen</h2>
                <p>Bildergalerie mit Filter nach Holzart und Raum <x-demo.extra /></p>
                <a href="{{ route('demo', ['paket' => 'standard', 'seite' => 'kontakt']) }}" class="knopf">Projekt besprechen</a>
            </div>
        </div>
    </section>
</x-demo.tischlerei>
