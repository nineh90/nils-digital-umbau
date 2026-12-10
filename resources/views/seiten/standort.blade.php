@php
    /*
     * Standortseite (NID-87). Nur der Firmensitz trägt eine Adresse – für
     * alle anderen Orte ist die Auszeichnung ein Service mit areaServed.
     * Ein LocalBusiness in Hamburg zu behaupten, wo es kein Büro gibt, wäre
     * genau die Art Angabe, für die Google Seiten abstraft.
     */
    $istSitz = $standort->slug === 'ibbenbueren';

    $jsonld = $istSitz
        ? [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Nils-Digital',
            'url' => url('/'),
            'email' => 'info@nils-digital.de',
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Ibbenbüren', 'addressCountry' => 'DE'],
            'areaServed' => ['Ibbenbüren', 'Tecklenburger Land', 'Münster', 'Osnabrück'],
        ]
        : [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $standort->title,
            'serviceType' => 'Webentwicklung',
            'provider' => ['@type' => 'Organization', 'name' => 'Nils-Digital', 'url' => url('/')],
            'areaServed' => ['@type' => 'City', 'name' => $standort->city],
        ];
@endphp

<x-layouts.oeffentlich :titel="$standort->title" :beschreibung="$standort->description" :jsonld="$jsonld">

    <x-seitenkopf :ueberschrift="$standort->title" :text="$standort->intro" />

    <div class="mx-auto max-w-5xl px-5 py-14">
        <div class="fliesstext max-w-3xl">
            {!! app(\App\Support\Markdown::class)->toHtml($standort->content) !!}
        </div>

        @if ($standort->projects->isNotEmpty())
            <section class="mt-16" aria-labelledby="projekte">
                <h2 id="projekte" class="text-2xl">Projekte {{ $istSitz ? 'aus' : 'für' }} {{ $standort->city }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    @foreach ($standort->projects as $projekt)
                        <x-projektkachel :projekt="$projekt" />
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-16" aria-labelledby="weiter">
            <h2 id="weiter" class="text-2xl">Mehr erfahren</h2>
            <ul class="mt-4 flex flex-wrap gap-3">
                <li><a href="{{ route('leistungen') }}" class="inline-block rounded-lg border border-akzent px-5 py-2.5 text-sm text-akzent transition-colors hover:bg-akzent hover:text-flaeche">Leistungen &amp; Preise</a></li>
                @foreach ($gruppen as $gruppe)
                    <li><a href="{{ $gruppe->adresse() }}" class="inline-block rounded-lg border border-akzent px-5 py-2.5 text-sm text-akzent transition-colors hover:bg-akzent hover:text-flaeche">{{ $gruppe->name }}</a></li>
                @endforeach
                <li><a href="{{ route('demo', ['paket' => 'onepager']) }}" class="inline-block rounded-lg border border-akzent px-5 py-2.5 text-sm text-akzent transition-colors hover:bg-akzent hover:text-flaeche">Demo-Websites ansehen</a></li>
                <li><a href="{{ route('projektanfrage') }}" class="inline-block rounded-lg bg-akzent px-5 py-2.5 text-sm font-medium text-flaeche transition-colors hover:bg-akzent-hell">Projekt anfragen</a></li>
            </ul>
        </section>
    </div>
</x-layouts.oeffentlich>
