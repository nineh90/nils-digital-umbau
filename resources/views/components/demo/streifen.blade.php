@props(['leistung' => null])

{{--
    Der Streifen über jeder Demo.

    Er ist das Einzige, was hier zu Nils-Digital gehört – und muss klar sagen,
    dass der Betrieb darunter erfunden ist und was im Paket steckt. Name und
    Preis kommen aus der Redaktion, damit der Streifen nie einen alten Preis
    nennt. Zugeklappt per <details>, ganz ohne JavaScript.
--}}

<details class="streifen">
    <summary>
        <span><span class="streifen__marke">Demo von Nils-Digital</span> –
            so sieht das Paket {{ $leistung?->name ?? 'Website' }} aus</span>
        @if ($leistung?->priceLabel())
            <span class="streifen__preis">{{ $leistung->priceLabel() }}</span>
        @endif
        <span class="streifen__mehr">Was ist enthalten?</span>
    </summary>

    <div class="streifen__inhalt">
        <p>
            Der Betrieb auf dieser Seite ist <strong>erfunden</strong>.
            <strong>Design, Texte und Bilder sind frei wählbar</strong> – eure Seite sieht
            aus wie euer Betrieb, nicht wie diese Demo.
        </p>
        <p>
            Gezeigt wird <strong>nur die Website</strong>. Shopsysteme, KI-Anbindung,
            Online-Terminbuchung und andere Erweiterungen kosten extra – sie sind hier
            mit <span class="extra">Erweiterung</span> markiert.
        </p>
        <div class="streifen__links">
            <a href="{{ route('leistungen') }}#gruppe-webseiten">Alle Pakete und Preise</a>
            <a href="{{ route('projektanfrage') }}">Projekt anfragen</a>
            <a href="{{ route('start') }}">Zurück zu Nils-Digital</a>
        </div>
    </div>
</details>
