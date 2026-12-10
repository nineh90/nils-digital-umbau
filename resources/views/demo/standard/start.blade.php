<x-demo.tischlerei titel="Start" seite="start" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital im Paket Standard: eine erfundene Tischlerei mit drei Seiten.">

    <section class="holz-held">
        <div class="holz-held__text">
            <h1>Möbel, die bleiben</h1>
            <p>Küchen, Treppen und Einbauten aus massivem Holz – geplant mit euch, gebaut in unserer Werkstatt in Musterstadt.</p>
            <p>
                <a href="{{ route('demo', ['paket' => 'standard', 'seite' => 'kontakt']) }}" class="knopf">Beratung anfragen</a>
                <a href="{{ route('demo', ['paket' => 'standard', 'seite' => 'leistungen']) }}" class="knopf knopf--hell">Was wir bauen</a>
            </p>
        </div>
        <img src="/medien/demo/tischlerei-werkstatt.jpg" alt="Werkstatt der Tischlerei mit Hobelbänken, Werkzeug und gestapelten Eichenbrettern" width="1600" height="900">
    </section>

    <section class="abschnitt">
        <div class="breite raster">
            <div><span class="holz-zahl">1987</span><p>gegründet, heute in zweiter Generation</p></div>
            <div><span class="holz-zahl">6</span><p>Tischlerinnen und Tischler, zwei Azubis</p></div>
            <div><span class="holz-zahl">100 %</span><p>in der eigenen Werkstatt gefertigt</p></div>
        </div>
    </section>

    <section class="abschnitt abschnitt--abgesetzt">
        <div class="breite zweispaltig">
            <img src="/medien/demo/tischlerei-haende.jpg" alt="Hände eines Tischlers, die ein Eichenbrett hobeln, Späne kräuseln sich" width="1600" height="1067" loading="lazy">
            <div>
                <h2>Handwerk statt Katalog</h2>
                <p>Bei uns gibt es keine Möbel von der Stange. Wir kommen zu euch, messen auf, zeichnen und bauen genau das Stück, das in euren Raum passt.</p>
                <p>Das Holz beziehen wir aus nachhaltiger Forstwirtschaft, möglichst aus der Region. Und wenn in zwanzig Jahren eine Schublade klemmt, sind wir immer noch da.</p>
                <a href="{{ route('demo', ['paket' => 'standard', 'seite' => 'leistungen']) }}" class="knopf">Unsere Leistungen</a>
            </div>
        </div>
    </section>
</x-demo.tischlerei>
