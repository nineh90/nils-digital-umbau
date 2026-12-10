<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Eigene Seiten für Leistungsgruppen (NID-86) und Standorte (NID-87).
 */
class LandingpagesTest extends TestCase
{
    use RefreshDatabase;

    private function gruppe(array $werte = []): ServiceCategory
    {
        $gruppe = ServiceCategory::create(array_merge([
            'slug' => 'ki-automatisierung',
            'name' => 'KI-Automatisierung',
            'position' => 0,
            'page_active' => true,
            'page_title' => 'KI-Automatisierung für kleine Unternehmen',
            'page_description' => 'Beschreibung für Google.',
            'page_intro' => 'Einleitung.',
            'page_content' => "## Was sich automatisieren lässt\n\nText.",
        ], $werte));

        Service::create([
            'service_category_id' => $gruppe->id, 'slug' => 'ki-workflow', 'name' => 'Workflow-Automatisierung',
            'description' => 'Beschreibung.', 'price' => 790, 'unit' => 'eur-ab', 'monthly_price' => 109, 'position' => 0,
        ]);

        return $gruppe;
    }

    private function standort(array $werte = []): Location
    {
        // Die Migration legt Ibbenbüren und Hamburg schon an.
        return Location::updateOrCreate(['slug' => 'hamburg'], array_merge([
            'city' => 'Hamburg', 'title' => 'Webdesign für Hamburg und Umgebung',
            'description' => 'Beschreibung.', 'intro' => 'Einleitung.', 'content' => "## Barrierefrei\n\nText.",
            'is_active' => true,
        ], $werte));
    }

    public function test_leistungsgruppe_zeigt_text_und_preise_aus_der_redaktion(): void
    {
        $this->gruppe();

        $this->get('/leistungen/ki-automatisierung')
            ->assertOk()
            ->assertSee('<title>KI-Automatisierung für kleine Unternehmen', false)
            ->assertSee('<h2>Was sich automatisieren lässt</h2>', false)
            ->assertSee('Workflow-Automatisierung')
            ->assertSee('ab 790 €')
            ->assertSee('109 € / Monat');
    }

    public function test_ohne_freigabe_oder_text_gibt_es_keine_seite(): void
    {
        $this->gruppe(['page_active' => false]);
        $this->get('/leistungen/ki-automatisierung')->assertNotFound();

        ServiceCategory::query()->update(['page_active' => true, 'page_content' => null]);
        $this->get('/leistungen/ki-automatisierung')->assertNotFound();

        $this->get('/leistungen/gibt-es-nicht')->assertNotFound();
    }

    public function test_preisliste_verlinkt_die_eigene_seite(): void
    {
        $this->gruppe();

        $this->get('/leistungen')->assertSee('href="'.route('leistungen.gruppe', 'ki-automatisierung').'"', false);
    }

    public function test_standortseite_zeigt_text_und_projekte(): void
    {
        $standort = $this->standort();
        $projekt = Project::create(['slug' => 'kein-einzelfall', 'title' => 'KE!N EINZELFALL e.V.', 'type' => 'website', 'status' => 'live', 'description' => 'Verein.']);
        $standort->projects()->attach($projekt);

        $this->get('/webdesign-hamburg')
            ->assertOk()
            ->assertSee('<title>Webdesign für Hamburg und Umgebung', false)
            ->assertSee('Projekte für Hamburg')
            ->assertSee('KE!N EINZELFALL e.V.')
            ->assertDontSee('PostalAddress');
    }

    public function test_abgeschaltete_standorte_sind_weg(): void
    {
        $this->standort(['is_active' => false]);

        $this->get('/webdesign-hamburg')->assertNotFound();
        $this->get('/webdesign-musterstadt')->assertNotFound();
        $this->assertStringNotContainsString('/webdesign-hamburg', $this->get('/')->getContent());
    }

    public function test_sitemap_und_fusszeile_kennen_die_neuen_seiten(): void
    {
        $this->gruppe();
        $this->standort();

        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString(route('leistungen.gruppe', 'ki-automatisierung'), $xml);
        $this->assertStringContainsString(route('standort', 'hamburg'), $xml);

        $this->get('/')->assertSee('Webdesign Hamburg');
    }

    public function test_die_migration_bringt_die_ersten_inhalte_mit(): void
    {
        // RefreshDatabase läuft über die Migrationen, aber ohne Projekte und
        // Gruppen im Bestand: dann dürfen sie nichts anlegen, was ins Leere
        // zeigt – und die Standorte sind trotzdem da.
        $this->assertSame(['ibbenbueren', 'hamburg'], Location::orderBy('position')->pluck('slug')->all());
    }
}
