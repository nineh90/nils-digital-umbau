<x-demo.praxis titel="Check-up" seite="aktuelles" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Blogbeitrag einer erfundenen Hausarztpraxis.">

    <article class="abschnitt">
        <div class="breite fliesstext">
            <p class="praxis-datum">12. September 2026 · <a href="{{ route('demo', ['paket' => 'pro', 'seite' => 'aktuelles']) }}">Aktuelles</a></p>
            <h1>Check-up: Was bei der Gesundheitsuntersuchung passiert</h1>
            <img src="/medien/demo/praxis-behandlung.jpg" alt="Helles Sprechzimmer mit Liege und Schreibtisch" width="1600" height="1067" class="karte" style="margin-block: 1.5rem 2rem">
            <p>Gesetzlich Versicherte haben zwischen 18 und 34 Jahren einmal Anspruch auf eine Gesundheitsuntersuchung, ab 35 Jahren alle drei Jahre. Die Kosten übernimmt die Krankenkasse.</p>
            <h2>Was wir untersuchen</h2>
            <ul>
                <li>Gespräch über Vorerkrankungen, Lebensstil und Erkrankungen in der Familie</li>
                <li>Körperliche Untersuchung und Blutdruck</li>
                <li>Ab 35 auch Blutzucker und Cholesterin</li>
                <li>Impfstatus</li>
            </ul>
            <p>Bitte kommen Sie zur Blutabnahme nüchtern. Einen Termin vereinbaren Sie telefonisch.</p>
        </div>
    </article>
</x-demo.praxis>
