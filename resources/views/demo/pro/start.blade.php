<x-demo.praxis titel="Start" seite="start" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital im Paket Pro: eine erfundene Hausarztpraxis mit fünf Seiten und Blog.">

    <section class="abschnitt praxis-held">
        <div class="breite zweispaltig">
            <div>
                <h1>Ihre Hausarztpraxis mitten in Musterstadt</h1>
                <p>Wir begleiten Sie und Ihre Familie – von der Vorsorge über die Behandlung akuter Beschwerden bis zur Betreuung chronischer Erkrankungen.</p>
                <p>
                    <a href="{{ route('demo', ['paket' => 'pro', 'seite' => 'kontakt']) }}" class="knopf">Termin &amp; Kontakt</a>
                    <a href="{{ route('demo', ['paket' => 'pro', 'seite' => 'leistungen']) }}" class="knopf knopf--hell">Unsere Leistungen</a>
                </p>
            </div>
            <img src="/medien/demo/praxis-empfang.jpg" alt="Heller Empfangsbereich der Praxis mit Tresen aus hellem Holz und Pflanzen" width="1600" height="900">
        </div>
    </section>

    <section class="abschnitt">
        <div class="breite">
            <p class="praxis-hinweis"><strong>Grippeimpfung 2026:</strong> Ab sofort impfen wir ohne Termin während der Sprechzeiten. <a href="{{ route('demo.pro.beitrag', 'grippeimpfung') }}">Mehr erfahren</a></p>

            <div class="raster" style="margin-top: 2.5rem">
                <div class="karte"><div class="karte__text">
                    <h3>Sprechzeiten</h3>
                    <p>Mo, Di, Do 8 – 12 und 15 – 18 Uhr<br>Mi, Fr 8 – 12 Uhr</p>
                </div></div>
                <div class="karte"><div class="karte__text">
                    <h3>Rezepte &amp; Überweisungen</h3>
                    <p>Folgerezepte bestellen Sie telefonisch oder über das Rezeptformular. <x-demo.extra /></p>
                </div></div>
                <div class="karte"><div class="karte__text">
                    <h3>Neue Patientinnen und Patienten</h3>
                    <p>Wir nehmen derzeit neue Patienten auf. Bitte bringen Sie Ihre Versichertenkarte und vorhandene Befunde mit.</p>
                </div></div>
            </div>
        </div>
    </section>
</x-demo.praxis>
