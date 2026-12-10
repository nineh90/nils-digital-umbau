@props(['leistung'])

{{--
    Eine Leistung mit beiden Preisen, für Seiten ohne den Umschalter der
    Preisliste (Leistungsgruppen- und Standortseiten, NID-86/87).
--}}

<article class="flex flex-col rounded-2xl border border-linie bg-karte p-6">
    @if ($leistung->icon)
        <x-symbol :name="$leistung->icon" klasse="mb-3 h-7 w-7 text-akzent" />
    @endif

    <h3 class="text-lg">{{ $leistung->name }}</h3>

    <p class="mt-2 flex-1 text-sm leading-relaxed text-text-leise">{{ $leistung->description }}</p>

    <p class="mt-5 font-display text-xl text-akzent">{{ $leistung->priceLabel() ?? 'auf Anfrage' }}</p>

    @if ($leistung->hatAbo())
        <p class="mt-1 text-sm text-text-leise">oder {{ $leistung->aboLabel() }} im Abo</p>
    @endif
</article>
