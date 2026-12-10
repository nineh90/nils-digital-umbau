@props([
    'titel',
    'beschreibung' => null,
    'thema',
    'leistung' => null,
])

{{--
    Grundgerüst der Demoseiten (NID-85).

    Eigenes Layout statt oeffentlich.blade.php: Die Demo soll aussehen wie die
    Seite eines anderen Betriebs. Von Nils-Digital bleibt nur der Streifen
    oben – und das <x-seo> mit noindex, damit kein erfundener Betrieb im
    Google-Ergebnis landet.
--}}

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-seo :titel="$titel.' – Demo'" :beschreibung="$beschreibung" robots="noindex, follow" />

    @vite('resources/css/demo.css')
</head>
<body class="{{ $thema }}">
    <a href="#inhalt" class="sprunglink">Zum Inhalt springen</a>

    <x-demo.streifen :leistung="$leistung" />

    {{ $slot }}
</body>
</html>
