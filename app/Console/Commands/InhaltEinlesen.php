<?php

namespace App\Console\Commands;

use App\Support\Inhalt;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * Liest eine mit nd:inhalt-ausgeben erzeugte Datei ein und ersetzt die Inhalte.
 *
 * Ersetzen, nicht ergänzen: gäbe es einen Mischmodus, bliebe auf dem Ziel
 * stehen, was hier gelöscht wurde – etwa die 22 ausgedünnten Blogbeiträge, die
 * dann wieder aufträten. Der Befehl bildet deshalb den Stand der Quelle ab,
 * vollständig und mit denselben IDs.
 *
 * Dieselben IDs sind kein Selbstzweck: post_project verknüpft darüber, und
 * posts.legacy_id trägt die 301-Weiterleitungen der alten Adressen.
 */
class InhaltEinlesen extends Command
{
    protected $signature = 'nd:inhalt-einlesen
                            {--datei= : Quelldatei (Vorgabe: database/inhalt/inhalt.json)}
                            {--nur= : Nur diese Tabellen ersetzen, durch Komma getrennt (z. B. services,service_categories)}
                            {--entwuerfe-verwerfen : Entwürfe, die es nur hier gibt, bewusst mit ersetzen}
                            {--ohne-sicherung : Vorherigen Stand nicht wegschreiben}
                            {--force : Ohne Rückfrage ausführen}';

    protected $description = 'Ersetzt Beiträge, Projekte, Leistungen, Kundenstimmen und Team durch den Stand aus der Datei';

    public function handle(): int
    {
        $datei = $this->option('datei') ?: database_path('inhalt/inhalt.json');

        if (! File::exists($datei)) {
            $this->error("Keine Datei unter {$datei}.");

            return self::FAILURE;
        }

        $daten = json_decode(File::get($datei), true);

        if (! is_array($daten) || ! isset($daten['tabellen'])) {
            $this->error('Die Datei ist keine Ausgabe von nd:inhalt-ausgeben.');

            return self::FAILURE;
        }

        /*
         * Teilweise einlesen (NID-83). Der häufigste Fall ist eine neue
         * Preisliste: dafür muss posts nicht angefasst werden – und auf dem
         * Server liegen dort Sunnys Entwürfe, die es nur dort gibt.
         */
        $tabellen = Inhalt::TABELLEN;

        if ($this->option('nur')) {
            [$tabellen, $fehler] = Inhalt::auswahl(array_values(array_filter(array_map('trim', explode(',', $this->option('nur'))))));

            if ($fehler !== []) {
                foreach ($fehler as $satz) {
                    $this->error($satz);
                }

                return self::FAILURE;
            }
        }

        foreach ($tabellen as $tabelle) {
            if (! array_key_exists($tabelle, $daten['tabellen'])) {
                $this->error("{$tabelle} fehlt in der Datei – sie würde geleert und nicht wieder befüllt.");

                return self::FAILURE;
            }
        }

        if (in_array('posts', $tabellen, true) && ! $this->entwuerfeGeschuetzt($daten)) {
            return self::FAILURE;
        }

        $this->line('Datei vom '.($daten['erzeugt'] ?? 'unbekannt').', erzeugt auf '.($daten['quelle'] ?? 'unbekannt'));
        $this->newLine();

        foreach ($tabellen as $tabelle) {
            $this->line(sprintf(
                '  %-20s %4d hier  →  %4d aus der Datei',
                $tabelle,
                DB::table($tabelle)->count(),
                count($daten['tabellen'][$tabelle] ?? [])
            ));
        }

        $this->newLine();

        if (! $this->option('force') && ! $this->confirm('Diese Tabellen werden geleert und neu befüllt. Weiter?')) {
            $this->line('Abgebrochen.');

            return self::SUCCESS;
        }

        if (! $this->option('ohne-sicherung')) {
            $this->sicherung($datei);
        }

        try {
            DB::transaction(function () use ($daten, $tabellen) {
                // Rückwärts leeren: Kinder vor Eltern, sonst hängt ein
                // Fremdschlüssel an einer Zeile, die es nicht mehr gibt.
                foreach (array_reverse($tabellen) as $tabelle) {
                    DB::table($tabelle)->delete();
                }

                foreach ($tabellen as $tabelle) {
                    $zeilen = $daten['tabellen'][$tabelle] ?? [];

                    foreach (array_chunk($zeilen, 200) as $haeufchen) {
                        DB::table($tabelle)->insert($haeufchen);
                    }

                    $this->line(sprintf('  %-20s %d eingelesen', $tabelle, count($zeilen)));
                }
            });
        } catch (Throwable $e) {
            $this->error('Fehlgeschlagen, nichts geändert: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->zaehlerNachziehen($tabellen);

        $this->newLine();
        $this->info('Inhalte übernommen.');

        return self::SUCCESS;
    }

    /**
     * Der Stolperstein bei PostgreSQL.
     *
     * Die IDs kommen aus der Datei, der Zähler der Sequenz weiß davon nichts
     * und steht weiter auf 1. Der nächste in der Redaktion angelegte Beitrag
     * liefe dann in eine Kollision – und zwar erst irgendwann später, wenn
     * niemand mehr an den Transfer denkt. SQLite zieht seinen Zähler beim
     * Einfügen selbst nach, dort ist nichts zu tun.
     */
    /** @param  list<string>  $tabellen */
    private function zaehlerNachziehen(array $tabellen): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach ($tabellen as $tabelle) {
            // post_project hat keine eigene id-Spalte – und selbst wo eine ist,
            // muss nicht zwingend eine Sequenz daran hängen. setval(NULL, …)
            // wäre ein Fehler, also erst fragen.
            if (! DB::getSchemaBuilder()->hasColumn($tabelle, 'id')) {
                continue;
            }

            $sequenz = DB::selectOne('SELECT pg_get_serial_sequence(?, ?) AS seq', [$tabelle, 'id'])->seq ?? null;

            if (! $sequenz) {
                continue;
            }

            DB::statement(
                "SELECT setval(?, COALESCE((SELECT MAX(id) FROM {$tabelle}), 1), (SELECT MAX(id) IS NOT NULL FROM {$tabelle}))",
                [$sequenz]
            );
        }

        $this->line('  Sequenzen nachgezogen.');
    }

    /**
     * Hält an, wenn hier Entwürfe liegen, die die Datei nicht kennt.
     *
     * Sunny legt Entwürfe über die Schnittstelle direkt auf dem Server an.
     * Lokal gibt es sie nicht, also auch nicht in der Datei – ein Einlesen
     * von posts löschte sie, und die Sicherung im Container überlebt den
     * nächsten Deploy nicht. Erst nach --entwuerfe-verwerfen geht es weiter.
     *
     * @param  array{tabellen: array<string, list<array<string, mixed>>>}  $daten
     */
    private function entwuerfeGeschuetzt(array $daten): bool
    {
        // Über id und slug zugleich: lokal kann längst ein anderer Beitrag
        // dieselbe id tragen wie ein Entwurf, den es nur hier gibt.
        $bekannt = collect($daten['tabellen']['posts'] ?? [])
            ->map(fn ($zeile) => $zeile['id'].'|'.$zeile['slug'])
            ->flip();

        $nurHier = DB::table('posts')
            ->where('status', 'draft')
            ->orderBy('id')
            ->get(['id', 'slug', 'title'])
            ->reject(fn ($entwurf) => $bekannt->has($entwurf->id.'|'.$entwurf->slug));

        if ($nurHier->isEmpty() || $this->option('entwuerfe-verwerfen')) {
            return true;
        }

        $this->error("Hier liegen {$nurHier->count()} Entwürfe, die die Datei nicht kennt:");
        foreach ($nurHier as $entwurf) {
            $this->line("  #{$entwurf->id} {$entwurf->title}");
        }
        $this->line('Erst lokal nachziehen und neu ausgeben – oder ohne posts einlesen (--nur=…).');
        $this->line('Wer sie wirklich verwerfen will: --entwuerfe-verwerfen.');

        return false;
    }

    /** Schreibt den bisherigen Stand daneben, damit es einen Weg zurück gibt. */
    private function sicherung(string $datei): void
    {
        $ziel = dirname($datei).'/vorher-'.now()->format('Y-m-d-His').'.json';

        $this->callSilently('nd:inhalt-ausgeben', ['--datei' => $ziel]);

        $this->line('Bisheriger Stand gesichert: '.$ziel);
    }
}
