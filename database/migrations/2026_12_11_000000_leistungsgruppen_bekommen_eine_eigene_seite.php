<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Eine Leistungsgruppe kann eine eigene Seite bekommen (NID-86).
 *
 * Bisher gab es für alles nur /leistungen – eine Preisliste. Wer nach
 * „KI-Automatisierung für kleine Unternehmen" sucht, findet dort sechs
 * Zeilen und keinen Text, der erklärt, was dahintersteckt. Die Seite hängt
 * an der Gruppe, damit Preise und Text nie auseinanderlaufen: die Leistungen
 * darauf sind dieselben Datensätze wie auf der Preisliste.
 *
 * Die Migration bringt den ersten Text für KI-Automatisierung gleich mit,
 * so wie die Teamseite ihre Inhalte mitgenommen hat. Er ist ein Entwurf und
 * wird in der Redaktion weitergeschrieben.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_categories', function (Blueprint $table) {
            $table->boolean('page_active')->default(false)->after('note');
            $table->string('page_title')->nullable()->after('page_active');
            $table->string('page_description')->nullable()->after('page_title');
            $table->text('page_intro')->nullable()->after('page_description');
            $table->text('page_content')->nullable()->after('page_intro');
        });

        // Referenzen je Gruppe – ohne sie behauptet die Seite nur.
        Schema::create('project_service_category', function (Blueprint $table) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_category_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->primary(['project_id', 'service_category_id']);
        });

        $gruppe = DB::table('service_categories')->where('slug', 'ki-automatisierung')->first();

        if (! $gruppe) {
            return;
        }

        DB::table('service_categories')->where('id', $gruppe->id)->update([
            'page_active' => true,
            'page_title' => 'KI-Automatisierung für kleine Unternehmen',
            'page_description' => 'KI-Automatisierung für KMU, Selbstständige und Vereine: Abläufe, E-Mails, Dokumente und Chatbots – mit festen Preisen, aus Ibbenbüren für Münster, Osnabrück und ganz Deutschland.',
            'page_intro' => 'Wiederkehrende Arbeit abgeben, ohne die Kontrolle abzugeben: Wir bauen Automatisierungen, die in eure bestehenden Abläufe passen – und erklären, was sie tun.',
            'page_content' => <<<'MD'
## Was sich automatisieren lässt

Fast überall, wo jemand regelmäßig dasselbe tut, nur mit anderen Daten:

- **E-Mails und Anfragen** sortieren, beantworten lassen oder an die richtige Stelle weitergeben
- **Rechnungen, Bestellungen und Formulare** auslesen und dorthin übertragen, wo sie gebraucht werden
- **Anfragen von der Website** direkt als Aufgabe im eigenen System anlegen – so laufen bei uns selbst alle Projektanfragen
- **Fragen von Kunden** rund um die Uhr beantworten, mit einem Chatbot, der auf eure eigenen Inhalte trainiert ist

## So läuft ein Projekt

1. **Gespräch:** Ihr erzählt, wo die Zeit verloren geht. Das Erstgespräch kostet nichts.
2. **Vorschlag:** Wir sagen, was sich lohnt und was nicht, und nennen einen festen Preis.
3. **Umsetzung:** Wir bauen und testen mit echten Fällen aus eurem Alltag.
4. **Betrieb:** Im Abo überwachen wir die Abläufe und passen sie an, wenn sich etwas ändert.

## Und die Daten?

Wir klären vor dem Start, welche Daten wohin fließen, und wählen die Werkzeuge danach aus. Wo Daten das Haus nicht verlassen dürfen, läuft die KI bei euch auf dem eigenen Server statt bei einem fremden Anbieter – so wie bei Pflegedex, unserer Software für die Pflegedokumentation.
MD,
        ]);

        foreach (['pflegedex', 'lerndex'] as $i => $slug) {
            $projekt = DB::table('projects')->where('slug', $slug)->value('id');

            if ($projekt) {
                DB::table('project_service_category')->insert([
                    'project_id' => $projekt,
                    'service_category_id' => $gruppe->id,
                    'position' => $i,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_service_category');

        Schema::table('service_categories', function (Blueprint $table) {
            $table->dropColumn(['page_active', 'page_title', 'page_description', 'page_intro', 'page_content']);
        });
    }
};
