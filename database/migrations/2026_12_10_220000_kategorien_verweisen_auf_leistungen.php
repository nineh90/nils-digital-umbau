<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Jede Blog-Kategorie kann auf eine Leistungsgruppe zeigen (NID-77).
 *
 * Unter jedem Beitrag steht ein Kasten mit Links zu den Leistungen und zum
 * Projektfragebogen. Bisher verlinkte nur ein einziger von 31 Beiträgen auf
 * /leistungen – die Beiträge sind die meistgefundenen Seiten, führten aber
 * nirgendwohin. Zeigt die Kategorie auf eine Gruppe, springt der Link direkt
 * dorthin; sonst auf den Anfang der Leistungsseite.
 *
 * Bewusst an der Kategorie und nicht im Beitragstext: Links in den Texten
 * hätten bedeutet, die Tabelle posts auf dem Server zu ersetzen – und dort
 * liegen Sunnys Entwürfe, die es nur dort gibt. So bringt der Deploy eine
 * Spalte und ihre Werte mit, ohne dass ein Inhalt eingelesen werden muss.
 *
 * Ohne Fremdschlüssel-Bedingung: nd:inhalt-einlesen leert und füllt die
 * Tabellen in fester Reihenfolge, categories vor service_categories. Eine
 * Bedingung liesse genau das scheitern. Eine gelöschte Gruppe fällt in der
 * Ansicht einfach auf den allgemeinen Link zurück.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('service_category_id')->nullable()->after('text_color');
        });

        // Die bestehenden Inhalte gleich mitnehmen – über die Slugs, weil
        // die IDs lokal und auf dem Server nicht zwingend gleich sind.
        foreach ([
            'projekte' => 'webseiten',
        ] as $kategorie => $gruppe) {
            $gruppenId = DB::table('service_categories')->where('slug', $gruppe)->value('id');

            if ($gruppenId) {
                DB::table('categories')->where('slug', $kategorie)->update(['service_category_id' => $gruppenId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('service_category_id');
        });
    }
};
