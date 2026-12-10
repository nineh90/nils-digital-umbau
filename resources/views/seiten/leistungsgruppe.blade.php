@php
    /*
     * Eigene Seite einer Leistungsgruppe (NID-86). Text, Titel und Projekte
     * kommen aus der Redaktion an der Gruppe, die Leistungen sind dieselben
     * Datensätze wie auf der Preisliste – Preis und Text laufen so nie
     * auseinander.
     */
    $jsonld = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $gruppe->page_title ?: $gruppe->name,
        'serviceType' => $gruppe->name,
        'description' => $gruppe->page_description,
        'provider' => ['@type' => 'Organization', 'name' => 'Nils-Digital', 'url' => url('/')],
        'areaServed' => ['Ibbenbüren', 'Münster', 'Osnabrück', 'Deutschland'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => $gruppe->name,
            'itemListElement' => $gruppe->services->map(fn ($l) => array_filter([
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $l->name],
                'price' => $l->price,
                'priceCurrency' => $l->price ? 'EUR' : null,
            ]))->values()->all(),
        ],
    ];
@endphp

<x-layouts.oeffentlich
    :titel="$gruppe->page_title ?: $gruppe->name"
    :beschreibung="$gruppe->page_description"
    :jsonld="$jsonld">

    <x-seitenkopf :ueberschrift="$gruppe->page_title ?: $gruppe->name" :text="$gruppe->page_intro" />

    <div class="mx-auto max-w-5xl px-5 py-14">
        <div class="fliesstext max-w-3xl">
            {!! app(\App\Support\Markdown::class)->toHtml($gruppe->page_content) !!}
        </div>

        <section class="mt-16" aria-labelledby="preise">
            <h2 id="preise" class="text-2xl">Leistungen und Preise</h2>
            @if ($gruppe->note)
                <p class="mt-2 max-w-2xl text-sm text-text-leise">{{ $gruppe->note }}</p>
            @endif
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($gruppe->services as $leistung)
                    <x-leistungskachel :leistung="$leistung" />
                @endforeach
            </div>
            <p class="mt-6 text-sm text-text-leise">
                Wie Festpreis und Abo sich unterscheiden, steht auf der
                <a href="{{ route('leistungen') }}" class="text-akzent hover:underline">Seite mit allen Preisen</a>.
            </p>
        </section>

        @if ($gruppe->projects->isNotEmpty())
            <section class="mt-16" aria-labelledby="projekte">
                <h2 id="projekte" class="text-2xl">Aus unseren Projekten</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    @foreach ($gruppe->projects as $projekt)
                        <x-projektkachel :projekt="$projekt" />
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-16 rounded-2xl border border-linie bg-karte p-8">
            <h2 class="text-xl">Klingt nach eurem Fall?</h2>
            <p class="mt-3 text-text-leise">Erzählt uns im Projektfragebogen, worum es geht. Das Erstgespräch kostet nichts.</p>
            <a href="{{ route('projektanfrage') }}"
               class="mt-6 inline-block rounded-lg bg-akzent px-6 py-3 font-medium text-flaeche transition-colors hover:bg-akzent-hell">
                Projekt anfragen
            </a>
        </section>
    </div>
</x-layouts.oeffentlich>
