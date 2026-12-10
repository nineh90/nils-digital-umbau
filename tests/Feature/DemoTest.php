<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Demoseiten je Website-Paket (NID-85).
 */
class DemoTest extends TestCase
{
    use RefreshDatabase;

    private function paket(string $slug = 'basic-website', array $werte = []): Service
    {
        $gruppe = ServiceCategory::firstOrCreate(['slug' => 'webseiten'], ['name' => 'Webseiten', 'position' => 1]);

        return Service::create(array_merge([
            'service_category_id' => $gruppe->id,
            'slug' => $slug,
            'name' => 'Basic Website (Onepager)',
            'description' => 'Beschreibung.',
            'price' => 599,
            'unit' => 'eur-ab',
            'position' => 0,
        ], $werte));
    }

    /** @return list<list<string>> */
    public static function seiten(): array
    {
        return [
            ['/demo/onepager'],
            ['/demo/standard'], ['/demo/standard/leistungen'], ['/demo/standard/kontakt'],
            ['/demo/pro'], ['/demo/pro/praxis'], ['/demo/pro/leistungen'], ['/demo/pro/aktuelles'], ['/demo/pro/kontakt'],
            ['/demo/pro/aktuelles/grippeimpfung'], ['/demo/pro/aktuelles/check-up'],
        ];
    }

    /**
     * Jede Seite steht auf noindex und sagt, dass der Betrieb erfunden ist
     * und Erweiterungen extra kosten.
     */
    #[DataProvider('seiten')]
    public function test_jede_demoseite_ist_als_demo_erkennbar(string $pfad): void
    {
        $this->get($pfad)
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('Demo von Nils-Digital')
            ->assertSee('erfunden')
            ->assertSee('Design, Texte und Bilder sind frei wählbar')
            ->assertSee('kosten extra');
    }

    public function test_der_streifen_nennt_paket_und_preis_aus_der_redaktion(): void
    {
        $this->paket();

        $this->get('/demo/onepager')
            ->assertSee('Basic Website (Onepager)')
            ->assertSee('ab 599 €');
    }

    public function test_unbekannte_seiten_gibt_es_nicht(): void
    {
        $this->get('/demo/onepager/kontakt')->assertNotFound();
        $this->get('/demo/gross')->assertNotFound();
        $this->get('/demo/pro/aktuelles/erfunden')->assertNotFound();
    }

    public function test_demos_stehen_nicht_in_der_sitemap(): void
    {
        $this->assertStringNotContainsString('/demo/', $this->get('/sitemap.xml')->getContent());
    }

    public function test_die_leistungsseite_verlinkt_die_demo_am_paket(): void
    {
        $this->paket(werte: ['demo_url' => '/demo/onepager']);

        $this->get('/leistungen')
            ->assertSee('href="/demo/onepager"', false)
            ->assertSee('Demo ansehen');
    }
}
