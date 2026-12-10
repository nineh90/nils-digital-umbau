<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Standortseiten (NID-87): /webdesign-ibbenbueren, /webdesign-hamburg.
 *
 * Nur für Orte mit echtem Bezug – dem Firmensitz und Gegenden, aus denen
 * Kunden kommen. Dieselbe Seite mit anderem Ortsnamen wertet Google als
 * Brückenseite ab; deshalb trägt jeder Standort eigenen Text und eigene
 * Projekte. Ein neuer Ort ist danach Redaktionsarbeit, kein Programmieren.
 *
 * Die ersten beiden Texte kommen mit der Migration. Sie sind Entwürfe.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('city');
            $table->string('title');
            $table->string('description')->nullable();
            $table->text('intro')->nullable();
            $table->text('content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('location_project', function (Blueprint $table) {
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->primary(['location_id', 'project_id']);
        });

        $standorte = [
            [
                'slug' => 'ibbenbueren',
                'city' => 'Ibbenbüren',
                'title' => 'Webdesign in Ibbenbüren',
                'description' => 'Website erstellen lassen in Ibbenbüren: Webentwicklung, Apps und KI-Automatisierung von Nils-Digital – persönlich, mit festen Preisen, für das Tecklenburger Land, Münster und Osnabrück.',
                'intro' => 'Nils-Digital sitzt in Ibbenbüren. Ihr bekommt hier keine Agentur mit wechselnden Ansprechpartnern, sondern die Menschen, die eure Seite auch bauen.',
                'content' => <<<'MD'
## Persönlich statt anonym

Wer in Ibbenbüren, im Tecklenburger Land, in Münster oder Osnabrück eine Website erstellen lassen will, kann uns auch einfach treffen. Viele Fragen sind im Gespräch am Tisch schneller geklärt als in zehn E-Mails.

## Was wir hier bauen

- **Websites** vom Onepager bis zur Seite mit eigenem Blog – zum Festpreis oder im monatlichen Abo
- **Webanwendungen und Apps** mit Laravel, Flutter und Dart
- **KI-Automatisierung**, die wiederkehrende Arbeit abnimmt

Lerndex und Pflegedex, unsere eigenen Produkte, sind hier in Ibbenbüren entstanden.
MD,
                'position' => 0,
                'projekte' => ['lerndex', 'pflegedex'],
            ],
            [
                'slug' => 'hamburg',
                'city' => 'Hamburg',
                'title' => 'Webdesign für Hamburg und Umgebung',
                'description' => 'Website erstellen lassen für Hamburg und Umgebung: barrierefreie Websites, Webanwendungen und KI-Automatisierung von Nils-Digital – mit Projekten für Hamburger Vereine und Selbstständige.',
                'intro' => 'Ein guter Teil unserer Kunden kommt aus Hamburg und dem Umland. Die Zusammenarbeit läuft über Telefon, Video und E-Mail – direkt mit den Menschen, die eure Seite bauen.',
                'content' => <<<'MD'
## Barrierefrei von Grund auf

Zwei unserer Hamburger Projekte haben dasselbe Ziel: Menschen sollen die Seite nutzen können, egal wie sie lesen, sehen oder sich bewegen. Bei KE!N EINZELFALL e.V. heißt das ruhige Gestaltung, klare Wege und ein Notausgang, der die Seite sofort verlässt. Bei Fahrlehrerin Sarah lassen sich Schriftgröße, Kontrast und Bewegung direkt auf der Seite einstellen.

## Was wir für euch bauen

- **Websites** vom Onepager bis zur Seite mit eigenem Blog – zum Festpreis oder im monatlichen Abo
- **Webanwendungen** wie die Vermittlung bei Gemeinsam Freude schenken
- **KI-Automatisierung** für wiederkehrende Arbeit
MD,
                'position' => 1,
                'projekte' => ['kein-einzelfall', 'fahrlehrerin-sarah', 'gemeinsam-freude-schenken'],
            ],
        ];

        foreach ($standorte as $standort) {
            $projekte = $standort['projekte'];
            unset($standort['projekte']);

            $id = DB::table('locations')->insertGetId($standort + ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]);

            foreach ($projekte as $i => $slug) {
                $projekt = DB::table('projects')->where('slug', $slug)->value('id');

                if ($projekt) {
                    DB::table('location_project')->insert(['location_id' => $id, 'project_id' => $projekt, 'position' => $i]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('location_project');
        Schema::dropIfExists('locations');
    }
};
