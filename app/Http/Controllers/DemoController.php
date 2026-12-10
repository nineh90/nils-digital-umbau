<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

/**
 * Demoseiten je Website-Paket (NID-85).
 *
 * Erfundene Betriebe, die zeigen, was ein Paket umfasst: der Onepager eine
 * Seite, Standard drei, Pro fünf mit Blog. Die Texte stehen bewusst im Blade
 * und nicht in der Redaktion – sie sind Muster, keine Inhalte von
 * Nils-Digital. Was aus der Redaktion kommt, ist das, was sich ändern kann:
 * Name und Preis des Pakets im Streifen oben.
 *
 * Alle Demos stehen auf noindex und fehlen in der Sitemap. Ein erfundenes
 * Café gehört nicht in die Google-Suche.
 */
class DemoController extends Controller
{
    /** Paket => [Leistung, erlaubte Unterseiten]. Die erste ist die Startseite. */
    public const PAKETE = [
        'onepager' => ['basic-website', ['start']],
        'standard' => ['standard-website', ['start', 'leistungen', 'kontakt']],
        'pro' => ['pro-website', ['start', 'praxis', 'leistungen', 'aktuelles', 'kontakt']],
    ];

    /** Die beiden Beiträge im Blog der Pro-Demo. */
    public const BEITRAEGE = ['grippeimpfung', 'check-up'];

    public function zeigen(string $paket, string $seite = 'start'): View
    {
        [$slug, $seiten] = self::PAKETE[$paket];

        abort_unless(in_array($seite, $seiten, true), 404);

        return view("demo.{$paket}.{$seite}", [
            'paket' => $paket,
            'leistung' => Service::where('slug', $slug)->first(),
        ]);
    }

    public function beitrag(string $beitrag): View
    {
        abort_unless(in_array($beitrag, self::BEITRAEGE, true), 404);

        return view("demo.pro.beitrag-{$beitrag}", [
            'paket' => 'pro',
            'leistung' => Service::where('slug', self::PAKETE['pro'][0])->first(),
        ]);
    }
}
