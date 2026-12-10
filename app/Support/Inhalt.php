<?php

namespace App\Support;

/**
 * Was beim Übertragen zwischen lokal und Server mitgeht – und was nicht.
 *
 * Die Reihenfolge ist die der Fremdschlüssel: Eltern vor Kindern. Beim
 * Einlesen wird sie umgekehrt durchlaufen, damit nichts an einer Beziehung
 * hängen bleibt, deren Gegenstück schon weg ist.
 */
class Inhalt
{
    /** @var list<string> */
    public const TABELLEN = [
        'categories',
        'posts',
        'post_links',
        'products',
        'projects',
        'post_project',
        'service_categories',
        'services',
        'project_service_category',
        'locations',
        'location_project',
        'reviews',
        'team_members',
    ];

    /**
     * Wer wen braucht (NID-83): Elterntabelle => Tabellen, die auf sie zeigen.
     *
     * Wird nur ein Teil eingelesen, muss jede gewählte Elterntabelle ihre
     * Kinder mitnehmen. Sonst leerte das Einlesen eine Tabelle, auf die noch
     * Zeilen zeigen, die stehen bleiben – auf PostgreSQL scheitert das am
     * Fremdschlüssel, auf SQLite bliebe es still kaputt.
     *
     * @var array<string, list<string>>
     */
    public const ABHAENGIG = [
        'categories' => ['posts'],
        'posts' => ['post_links', 'products', 'post_project'],
        'projects' => ['post_project', 'project_service_category', 'location_project'],
        'service_categories' => ['services', 'project_service_category'],
        'locations' => ['location_project'],
    ];

    /**
     * Prüft eine Auswahl von Tabellen und bringt sie in die Reihenfolge von
     * TABELLEN. Liefert die Fehler als Sätze, leer heißt in Ordnung.
     *
     * @param  list<string>  $auswahl
     * @return array{0: list<string>, 1: list<string>}
     */
    public static function auswahl(array $auswahl): array
    {
        $fehler = [];

        foreach (array_diff($auswahl, self::TABELLEN) as $unbekannt) {
            $fehler[] = "{$unbekannt} gehört nicht zu den Inhaltstabellen.";
        }

        foreach ($auswahl as $tabelle) {
            $fehlend = array_diff(self::ABHAENGIG[$tabelle] ?? [], $auswahl);

            if ($fehlend !== []) {
                $fehler[] = "{$tabelle} geht nur zusammen mit ".implode(', ', $fehlend).'.';
            }
        }

        return [array_values(array_intersect(self::TABELLEN, $auswahl)), $fehler];
    }

    /**
     * Tabellen, die bewusst draußen bleiben.
     *
     * users steht ganz oben und aus einem harten Grund: lokal liegt dort der
     * Vorgabewert aus DatabaseSeeder (info@nils-digital.de / umbau-lokal).
     * Ginge die Tabelle mit, schöbe der erste Transfer ein bekanntes Passwort
     * auf einen öffentlich erreichbaren Server. Zugänge werden auf dem Ziel
     * angelegt, nie übertragen.
     *
     * inquiries sind keine Inhalte, sondern Post: Anfragen entstehen dort, wo
     * das Formular abgeschickt wurde, und gehören nur dorthin. Ein Transfer
     * von lokal ersetzte auf dem Server echte Anfragen durch Testeinträge.
     *
     * Der Rest ist Laufzeit: Sitzungen, Zwischenspeicher, Warteschlangen und
     * der Migrationsstand gehören der jeweiligen Maschine.
     */
    public const NICHT_UEBERTRAGEN = [
        'users',
        'inquiries',
        'password_reset_tokens',
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'migrations',
    ];
}
