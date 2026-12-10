<x-demo.praxis titel="Leistungen" seite="leistungen" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Leistungsseite einer erfundenen Hausarztpraxis.">

    <section class="abschnitt">
        <div class="breite">
            <h1>Unsere Leistungen</h1>
            <p class="leise" style="max-width: 40rem">Als Hausarztpraxis sind wir Ihre erste Anlaufstelle – und koordinieren, wenn Fachärzte dazukommen.</p>

            <div class="raster" style="margin-top: 2.5rem">
                <div class="karte"><div class="karte__text"><h3>Vorsorge</h3><p>Gesundheits-Check-up, Hautkrebs-Screening, Impfberatung und Impfungen.</p></div></div>
                <div class="karte"><div class="karte__text"><h3>Akute Beschwerden</h3><p>Infekte, Schmerzen, Verletzungen – bei Bedarf noch am selben Tag.</p></div></div>
                <div class="karte"><div class="karte__text"><h3>Chronische Erkrankungen</h3><p>Betreuung bei Diabetes, Bluthochdruck, Asthma und COPD, auch in Behandlungsprogrammen.</p></div></div>
                <div class="karte"><div class="karte__text"><h3>Diagnostik</h3><p>Labor, EKG, Langzeit-Blutdruck, Lungenfunktion und Ultraschall.</p></div></div>
                <div class="karte"><div class="karte__text"><h3>Hausbesuche</h3><p>Für Patientinnen und Patienten, die nicht mehr in die Praxis kommen können.</p></div></div>
                <div class="karte"><div class="karte__text"><h3>Reisemedizin</h3><p>Beratung und Impfungen vor Fernreisen – bitte frühzeitig einen Termin vereinbaren.</p></div></div>
            </div>
        </div>
    </section>

    <section class="abschnitt abschnitt--abgesetzt">
        <div class="breite zweispaltig">
            <img src="/medien/demo/praxis-behandlung.jpg" alt="Helles Sprechzimmer mit Liege, Schreibtisch und Blick ins Grüne" width="1600" height="1067" loading="lazy" class="karte">
            <div>
                <h2>Fragen vorab?</h2>
                <p>Unser Praxis-Assistent beantwortet häufige Fragen rund um die Uhr – zu Sprechzeiten, Rezepten und Unterlagen. <x-demo.extra /></p>
                <a href="{{ route('demo', ['paket' => 'pro', 'seite' => 'kontakt']) }}" class="knopf">Kontakt aufnehmen</a>
            </div>
        </div>
    </section>
</x-demo.praxis>
