<x-demo.praxis titel="Grippeimpfung 2026" seite="aktuelles" :leistung="$leistung"
    beschreibung="Demo-Website von Nils-Digital: Blogbeitrag einer erfundenen Hausarztpraxis.">

    <article class="abschnitt">
        <div class="breite fliesstext">
            <p class="praxis-datum">1. Oktober 2026 · <a href="{{ route('demo', ['paket' => 'pro', 'seite' => 'aktuelles']) }}">Aktuelles</a></p>
            <h1>Grippeimpfung 2026: ab sofort ohne Termin</h1>
            <img src="/medien/demo/praxis-impfung.jpg" alt="Pflaster wird nach einer Impfung auf einen Oberarm geklebt" width="1600" height="1067" class="karte" style="margin-block: 1.5rem 2rem">
            <p>Der Impfstoff für diese Saison ist da. Während der Sprechzeiten impfen wir ohne vorherigen Termin – bitte bringen Sie Ihren Impfpass mit.</p>
            <h2>Für wen die Impfung empfohlen ist</h2>
            <p>Die Ständige Impfkommission empfiehlt die jährliche Grippeimpfung unter anderem für:</p>
            <ul>
                <li>Menschen ab 60 Jahren</li>
                <li>Menschen mit chronischen Erkrankungen</li>
                <li>Schwangere</li>
                <li>Beschäftigte im Gesundheitswesen und in der Pflege</li>
            </ul>
            <p>Ob die Impfung für Sie sinnvoll ist, besprechen wir gern in der Sprechstunde.</p>
            <h2>Warum jetzt?</h2>
            <p>Bis der Schutz aufgebaut ist, dauert es etwa zwei Wochen. Wer sich im Oktober oder November impfen lässt, ist geschützt, bevor die Grippewelle üblicherweise beginnt.</p>
        </div>
    </article>
</x-demo.praxis>
