<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use App\Support\Inhalt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Der einmalige Weg lokal → Server, den CLAUDE.md als offenen Punkt führt.
 *
 * Getestet wird gegen den echten Altbestand, weil genau dessen Eigenheiten das
 * Verfahren brechen könnten: Verknüpfungen über post_project, legacy_id als
 * Träger der 301-Weiterleitungen, Kategorien mit Fremdschlüsseln.
 */
class InhaltTransferTest extends TestCase
{
    use RefreshDatabase;

    private string $datei;

    protected function setUp(): void
    {
        parent::setUp();

        $this->datei = storage_path('framework/testing/inhalt-test.json');
        Artisan::call('nd:import-legacy', ['--ohne-bilder' => true]);
    }

    protected function tearDown(): void
    {
        File::delete($this->datei);
        File::delete(File::glob(dirname($this->datei).'/vorher-*.json'));

        parent::tearDown();
    }

    /**
     * Liest eine Tabelle in stabiler Reihenfolge.
     *
     * Ohne order by gibt PostgreSQL die Zeilen nach delete und insert in einer
     * anderen Folge zurueck als SQLite. Positionsweise verglichen schlaegt der
     * Test dann fehl, obwohl derselbe Bestand drin steht – sortiert wird nach
     * dem Inhalt der Zeile, weil post_project keine id hat.
     *
     * @return list<array<string, mixed>>
     */
    private function lesen(string $tabelle): array
    {
        return DB::table($tabelle)->get()
            ->map(fn ($z) => (array) $z)
            ->sortBy(fn ($z) => json_encode($z))
            ->values()
            ->all();
    }

    public function test_der_stand_ueberlebt_ausgeben_und_einlesen_unveraendert(): void
    {
        $vorher = collect(Inhalt::TABELLEN)->mapWithKeys(fn ($t) => [$t => $this->lesen($t)]);

        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);

        // Alles kaputt machen, was der Transfer wiederherstellen soll.
        Post::query()->delete();
        Project::query()->delete();

        Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        foreach (Inhalt::TABELLEN as $tabelle) {
            $this->assertEquals(
                $vorher[$tabelle],
                $this->lesen($tabelle),
                "Tabelle {$tabelle} kam nicht unverändert zurück."
            );
        }
    }

    /*
     * Der Grund, warum die IDs mitgehen muessen: post_project verknuepft
     * darueber, und legacy_id traegt die 301-Weiterleitungen.
     */
    public function test_verknuepfungen_und_weiterleitungen_bleiben_heil(): void
    {
        $beitrag = Post::whereNotNull('legacy_id')->has('projects')->firstOrFail();
        $alteAdresse = '/pages/blog-post.html?id='.$beitrag->legacy_id;
        $ziel = $this->get($alteAdresse)->headers->get('Location');

        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $this->assertNotEmpty(DB::table('post_project')->get());
        $this->get($alteAdresse)->assertRedirect($ziel);
    }

    /*
     * Die Falle, die diesen Befehl gefaehrlich machen wuerde: lokal liegt in
     * users der Vorgabewert aus DatabaseSeeder. Ginge die Tabelle mit, schoebe
     * der erste Transfer ein bekanntes Passwort auf einen oeffentlichen Server.
     */
    public function test_zugaenge_gehen_niemals_mit(): void
    {
        User::create([
            'name' => 'Nur hier',
            'email' => 'lokal@nils-digital.de',
            'password' => bcrypt('umbau-lokal'),
        ]);

        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        $roh = File::get($this->datei);

        $this->assertStringNotContainsString('lokal@nils-digital.de', $roh);
        $this->assertStringNotContainsString('users', json_encode(array_keys(
            json_decode($roh, true)['tabellen']
        )));

        foreach (Inhalt::NICHT_UEBERTRAGEN as $tabelle) {
            $this->assertNotContains($tabelle, Inhalt::TABELLEN);
        }
    }

    public function test_ein_zugang_auf_dem_ziel_ueberlebt_den_transfer(): void
    {
        $nils = User::create([
            'name' => 'Auf dem Server',
            'email' => 'server@nils-digital.de',
            'password' => bcrypt('etwas-eigenes'),
        ]);

        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $this->assertDatabaseHas('users', ['id' => $nils->id, 'email' => 'server@nils-digital.de']);
    }

    public function test_die_sicherung_haelt_den_stand_von_vorher_fest(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);

        $anzahlVorher = Post::count();
        Post::query()->delete();

        Artisan::call('nd:inhalt-einlesen', ['--datei' => $this->datei, '--force' => true]);

        $sicherungen = File::glob(dirname($this->datei).'/vorher-*.json');
        $this->assertCount(1, $sicherungen);

        $gesichert = json_decode(File::get($sicherungen[0]), true);
        $this->assertCount(0, $gesichert['tabellen']['posts'], 'Die Sicherung zeigt nicht den Stand vor dem Einlesen.');
        $this->assertSame($anzahlVorher, Post::count());
    }

    /*
     * Der Grund fuer das Nachziehen der Sequenzen: die IDs kommen aus der
     * Datei, der Zaehler weiss davon nichts. Auf PostgreSQL liefe der naechste
     * in der Redaktion angelegte Beitrag sonst in eine Kollision – und zwar
     * erst irgendwann spaeter, wenn niemand mehr an den Transfer denkt.
     */
    public function test_nach_dem_einlesen_laesst_sich_weiter_anlegen(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $hoechste = Post::max('id');

        $neu = Post::create([
            'category_id' => Post::first()->category_id,
            'slug' => 'nach-dem-transfer',
            'title' => 'Nach dem Transfer',
            'teaser' => 'Kurzfassung.',
            'content' => 'Text.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->assertGreaterThan($hoechste, $neu->id);
        $this->assertSame(1, Post::where('slug', 'nach-dem-transfer')->count());
    }

    public function test_eine_kaputte_datei_aendert_nichts(): void
    {
        File::put($this->datei, '{"kein":"transfer"}');

        $vorher = Post::count();

        $this->assertSame(
            1,
            Artisan::call('nd:inhalt-einlesen', ['--datei' => $this->datei, '--force' => true])
        );
        $this->assertSame($vorher, Post::count());
    }

    /**
     * Legt einen Entwurf an, wie Sunny ihn über die Schnittstelle schreibt:
     * nur hier, nicht in der Datei.
     */
    private function entwurfNurHier(): Post
    {
        return Post::create([
            'category_id' => Post::first()->category_id,
            'slug' => 'entwurf-von-sunny',
            'title' => 'Entwurf von Sunny',
            'teaser' => 'Kurzfassung.',
            'content' => 'Text.',
            'status' => 'draft',
        ]);
    }

    /*
     * NID-83: Eine neue Preisliste muss auf den Server, ohne posts anzufassen.
     */
    public function test_nur_ausgewaehlte_tabellen_werden_ersetzt(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);

        DB::table('services')->update(['price' => 1]);
        $entwurf = $this->entwurfNurHier();

        $code = Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--nur' => 'services,service_categories,project_service_category',
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $this->assertSame(0, $code, Artisan::output());
        $this->assertSame(0, DB::table('services')->where('price', 1)->count(), 'Die Leistungen kamen nicht aus der Datei.');
        $this->assertDatabaseHas('posts', ['id' => $entwurf->id, 'status' => 'draft']);
    }

    public function test_eine_elterntabelle_geht_nicht_ohne_ihre_kinder(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        $vorher = DB::table('service_categories')->count();
        DB::table('service_categories')->insert(['slug' => 'nur-hier', 'name' => 'Nur hier', 'position' => 99]);

        $code = Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--nur' => 'service_categories',
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $this->assertSame(1, $code);
        $this->assertStringContainsString('service_categories geht nur zusammen mit services', Artisan::output());
        $this->assertSame($vorher + 1, DB::table('service_categories')->count(), 'Es wurde trotzdem etwas geändert.');
    }

    public function test_unbekannte_tabellen_werden_abgewiesen(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);

        $code = Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--nur' => 'users',
            '--force' => true,
        ]);

        $this->assertSame(1, $code);
        $this->assertStringContainsString('users gehört nicht zu den Inhaltstabellen', Artisan::output());
    }

    /*
     * Der eigentliche Schutz: auch das volle Einlesen löscht Entwürfe, die es
     * nur hier gibt, nicht mehr stillschweigend – auch nicht mit --force,
     * denn so läuft es über SSH.
     */
    public function test_entwuerfe_die_nur_hier_liegen_halten_das_einlesen_an(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        $entwurf = $this->entwurfNurHier();

        $code = Artisan::call('nd:inhalt-einlesen', ['--datei' => $this->datei, '--force' => true, '--ohne-sicherung' => true]);

        $this->assertSame(1, $code);
        $this->assertStringContainsString('Entwurf von Sunny', Artisan::output());
        $this->assertDatabaseHas('posts', ['id' => $entwurf->id]);
    }

    public function test_ein_anderer_beitrag_mit_derselben_id_schuetzt_den_entwurf_nicht(): void
    {
        $entwurf = $this->entwurfNurHier();
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);

        // In der Datei trägt dieselbe id einen anderen Beitrag.
        $daten = json_decode(File::get($this->datei), true);
        foreach ($daten['tabellen']['posts'] as &$zeile) {
            if ($zeile['id'] === $entwurf->id) {
                $zeile['slug'] = 'ein-ganz-anderer-beitrag';
            }
        }
        File::put($this->datei, json_encode($daten));

        $code = Artisan::call('nd:inhalt-einlesen', ['--datei' => $this->datei, '--force' => true, '--ohne-sicherung' => true]);

        $this->assertSame(1, $code);
        $this->assertDatabaseHas('posts', ['id' => $entwurf->id, 'slug' => 'entwurf-von-sunny']);
    }

    public function test_entwuerfe_lassen_sich_bewusst_verwerfen(): void
    {
        Artisan::call('nd:inhalt-ausgeben', ['--datei' => $this->datei]);
        $entwurf = $this->entwurfNurHier();

        $code = Artisan::call('nd:inhalt-einlesen', [
            '--datei' => $this->datei,
            '--entwuerfe-verwerfen' => true,
            '--force' => true,
            '--ohne-sicherung' => true,
        ]);

        $this->assertSame(0, $code);
        $this->assertDatabaseMissing('posts', ['id' => $entwurf->id]);
    }
}
