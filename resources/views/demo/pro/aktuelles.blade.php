<x-demo.praxis titel="Aktuelles" seite="aktuelles" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Blog einer erfundenen Hausarztpraxis.">

    <section class="abschnitt">
        <div class="breite">
            <h1>Aktuelles aus der Praxis</h1>
            <p class="leise" style="max-width: 40rem">Neuigkeiten, Urlaubszeiten und Gesundheitsthemen – die Praxis pflegt die Beiträge selbst.</p>

            <div class="raster" style="margin-top: 2.5rem">
                <article class="karte">
                    <img src="/medien/demo/praxis-impfung.jpg" alt="Pflaster wird nach einer Impfung auf einen Oberarm geklebt" width="1600" height="1067" loading="lazy">
                    <div class="karte__text">
                        <p class="praxis-datum">1. Oktober 2026</p>
                        <h2 style="font-size: 1.35rem"><a href="{{ route('demo.pro.beitrag', 'grippeimpfung') }}">Grippeimpfung 2026: ab sofort ohne Termin</a></h2>
                        <p>Wer sich impfen lassen sollte und warum der Herbst der richtige Zeitpunkt ist.</p>
                    </div>
                </article>
                <article class="karte">
                    <img src="/medien/demo/praxis-behandlung.jpg" alt="Helles Sprechzimmer mit Liege und Schreibtisch" width="1600" height="1067" loading="lazy">
                    <div class="karte__text">
                        <p class="praxis-datum">12. September 2026</p>
                        <h2 style="font-size: 1.35rem"><a href="{{ route('demo.pro.beitrag', 'check-up') }}">Check-up: Was bei der Gesundheitsuntersuchung passiert</a></h2>
                        <p>Ab 35 alle drei Jahre – und was wir dabei untersuchen.</p>
                    </div>
                </article>
            </div>

            <p style="margin-top: 2rem">Newsletter mit neuen Beiträgen per E-Mail <x-demo.extra /></p>
        </div>
    </section>
</x-demo.praxis>
