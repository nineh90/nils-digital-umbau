<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\SunnyBeitragController;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Sunnys Schnittstelle für Beitragsentwürfe.
 *
 * Abgesichert ist vor allem, was sie nicht kann: ohne Token nichts, und mit
 * Token kein Weg zu einem veröffentlichten Beitrag.
 */
class SunnySchnittstelleTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'sunny-test-token';

    /** @var list<string> */
    private array $angelegteDateien = [];

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.sunny.token' => self::TOKEN, 'app.url' => 'https://nils-digital.de']);
    }

    protected function tearDown(): void
    {
        foreach ($this->angelegteDateien as $pfad) {
            File::delete(public_path($pfad));
        }

        parent::tearDown();
    }

    private function mitToken(): static
    {
        return $this->withToken(self::TOKEN);
    }

    private function entwurfDaten(array $werte = []): array
    {
        return array_merge([
            'title' => 'Fünf Ideen für KI im Handwerk',
            'teaser' => 'Was sich im Betrieb wirklich automatisieren lässt.',
            'content' => "Erster Absatz.\n\n## Zwischenüberschrift\n\n- Punkt eins\n- Punkt zwei",
        ], $werte);
    }

    private function beitrag(array $werte = []): Post
    {
        return Post::create(array_merge([
            'slug' => 'vorhanden',
            'title' => 'Vorhanden',
            'teaser' => 'Kurz.',
            'content' => 'Text.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $werte));
    }

    public function test_ohne_token_ist_alles_zu(): void
    {
        $this->getJson('/api/sunny/kategorien')->assertUnauthorized();
        $this->getJson('/api/sunny/beitraege')->assertUnauthorized();
        $this->postJson('/api/sunny/beitraege', $this->entwurfDaten())->assertUnauthorized();
        $this->withToken('falsch')->getJson('/api/sunny/beitraege')->assertUnauthorized();

        $this->assertSame(0, Post::count());
    }

    public function test_ohne_eingerichteten_token_ist_alles_zu(): void
    {
        config(['services.sunny.token' => '']);

        $this->withToken('')->getJson('/api/sunny/kategorien')->assertUnauthorized();
        $this->withHeader('Authorization', 'Bearer ')->getJson('/api/sunny/kategorien')->assertUnauthorized();
    }

    public function test_kategorien_mit_id_slug_und_name(): void
    {
        Category::create(['slug' => 'ki', 'name' => 'KI-Automatisierung']);

        $this->mitToken()->getJson('/api/sunny/kategorien')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'ki')
            ->assertJsonPath('data.0.name', 'KI-Automatisierung')
            ->assertJsonStructure(['data' => [['id', 'slug', 'name']]]);
    }

    public function test_anlegen_erzeugt_immer_einen_entwurf(): void
    {
        $kategorie = Category::create(['slug' => 'ki', 'name' => 'KI']);

        $antwort = $this->mitToken()
            ->postJson('/api/sunny/beitraege', $this->entwurfDaten(['category_id' => $kategorie->id]))
            ->assertCreated()
            ->assertJsonPath('slug', 'fuenf-ideen-fuer-ki-im-handwerk')
            ->assertJsonPath('status', 'draft')
            ->assertJsonPath('published_at', null)
            ->assertJsonPath('url', null);

        $post = Post::findOrFail($antwort->json('id'));
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->assertSame($kategorie->id, $post->category_id);

        // Öffentlich nirgends zu sehen.
        $this->get('/blog/fuenf-ideen-fuer-ki-im-handwerk')->assertNotFound();
        $this->get('/blog')->assertDontSee('Fünf Ideen für KI im Handwerk');
        $this->get('/blog/feed')->assertDontSee('Fünf Ideen für KI im Handwerk');
    }

    public function test_status_und_datum_werden_abgewiesen(): void
    {
        $this->mitToken()
            ->postJson('/api/sunny/beitraege', $this->entwurfDaten([
                'status' => 'published',
                'published_at' => now()->toIso8601String(),
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['status', 'published_at']);

        $this->assertSame(0, Post::count());

        $entwurf = $this->beitrag(['status' => 'draft', 'published_at' => null]);

        $this->mitToken()
            ->patchJson("/api/sunny/beitraege/{$entwurf->id}", ['status' => 'published'])
            ->assertUnprocessable();

        $this->assertSame('draft', $entwurf->fresh()->status);
        $this->assertNull($entwurf->fresh()->published_at);
    }

    public function test_es_gibt_keinen_weg_zum_veroeffentlichen_oder_loeschen(): void
    {
        $entwurf = $this->beitrag(['status' => 'draft', 'published_at' => null]);

        $this->mitToken()->deleteJson("/api/sunny/beitraege/{$entwurf->id}")->assertStatus(405);
        $this->mitToken()->putJson("/api/sunny/beitraege/{$entwurf->id}", ['status' => 'published'])->assertStatus(405);
        $this->mitToken()->postJson("/api/sunny/beitraege/{$entwurf->id}/veroeffentlichen")->assertNotFound();

        $this->assertSame('draft', $entwurf->fresh()->status);
    }

    public function test_slug_wird_eindeutig(): void
    {
        $this->beitrag(['slug' => 'fuenf-ideen-fuer-ki-im-handwerk']);

        $this->mitToken()->postJson('/api/sunny/beitraege', $this->entwurfDaten())
            ->assertJsonPath('slug', 'fuenf-ideen-fuer-ki-im-handwerk-2');
        $this->mitToken()->postJson('/api/sunny/beitraege', $this->entwurfDaten())
            ->assertJsonPath('slug', 'fuenf-ideen-fuer-ki-im-handwerk-3');
    }

    public function test_pflichtfelder(): void
    {
        $this->mitToken()->postJson('/api/sunny/beitraege', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'teaser', 'content']);

        $this->mitToken()->postJson('/api/sunny/beitraege', $this->entwurfDaten(['category_id' => 999]))
            ->assertJsonValidationErrors(['category_id']);
    }

    public function test_entwurf_laesst_sich_aendern(): void
    {
        $id = $this->mitToken()->postJson('/api/sunny/beitraege', $this->entwurfDaten())->json('id');

        $this->mitToken()
            ->patchJson("/api/sunny/beitraege/{$id}", ['title' => 'Drei Ideen', 'content' => 'Neuer Text.'])
            ->assertOk()
            ->assertJsonPath('slug', 'drei-ideen')
            ->assertJsonPath('status', 'draft');

        $post = Post::find($id);
        $this->assertSame('Neuer Text.', $post->content);
        $this->assertSame('Was sich im Betrieb wirklich automatisieren lässt.', $post->teaser);
    }

    public function test_veroeffentlichter_beitrag_ist_tabu(): void
    {
        $offen = $this->beitrag();

        $this->mitToken()
            ->patchJson("/api/sunny/beitraege/{$offen->id}", ['title' => 'Überschrieben'])
            ->assertForbidden();

        $this->assertSame('Vorhanden', $offen->fresh()->title);

        // Auch ein geplanter Beitrag (published mit Datum in der Zukunft)
        // ist kein Entwurf mehr.
        $geplant = $this->beitrag(['slug' => 'geplant', 'published_at' => now()->addWeek()]);
        $this->mitToken()->patchJson("/api/sunny/beitraege/{$geplant->id}", ['title' => 'X'])->assertForbidden();
    }

    public function test_liste_filtert_nach_status(): void
    {
        $this->beitrag();
        $this->beitrag(['slug' => 'entwurf', 'title' => 'Ein Entwurf', 'status' => 'draft', 'published_at' => null]);

        $this->mitToken()->getJson('/api/sunny/beitraege?status=draft')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Ein Entwurf')
            ->assertJsonStructure(['data' => [['id', 'slug', 'title', 'status', 'published_at', 'vorschau_url']]]);

        $this->mitToken()->getJson('/api/sunny/beitraege?status=published')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.url', 'https://nils-digital.de/blog/vorhanden');

        $this->mitToken()->getJson('/api/sunny/beitraege?limit=1')->assertJsonCount(1, 'data');
        $this->mitToken()->getJson('/api/sunny/beitraege?status=geloescht')->assertUnprocessable();
    }

    public function test_vorschau_link_oeffnet_ohne_anmeldung(): void
    {
        $vorschau = $this->mitToken()
            ->postJson('/api/sunny/beitraege', $this->entwurfDaten())
            ->json('vorschau_url');

        // Mit der öffentlichen Adresse, auch wenn der Aufruf übers Docker-Netz kam.
        $this->assertStringStartsWith('https://nils-digital.de/vorschau/link/', $vorschau);

        $pfad = substr($vorschau, strlen('https://nils-digital.de'));

        $this->get($pfad)
            ->assertOk()
            ->assertSee('Fünf Ideen für KI im Handwerk')
            ->assertSee('noindex, nofollow', false)
            ->assertSee('Entwurf – öffentlich noch nicht erreichbar.', false);
    }

    public function test_vorschau_link_ohne_gueltige_signatur_ist_zu(): void
    {
        $entwurf = $this->beitrag(['status' => 'draft', 'published_at' => null]);

        $this->get("/vorschau/link/{$entwurf->id}")->assertForbidden();

        $link = SunnyBeitragController::vorschauLink($entwurf);
        $pfad = substr($link, strlen('https://nils-digital.de'));

        // Andere id mit derselben Signatur.
        $anderer = $this->beitrag(['slug' => 'anderer', 'status' => 'draft', 'published_at' => null]);
        $this->get(str_replace("/link/{$entwurf->id}?", "/link/{$anderer->id}?", $pfad))->assertForbidden();

        // Nach Ablauf.
        $this->travel(SunnyBeitragController::VORSCHAU_TAGE + 1)->days();
        $this->get($pfad)->assertForbidden();
    }

    public function test_beitragsbild_wird_heruntergeladen(): void
    {
        $bild = imagecreatetruecolor(2400, 1200);
        ob_start();
        imagejpeg($bild);
        $jpeg = ob_get_clean();

        Http::fake(['8.8.8.8/*' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg'])]);

        $id = $this->mitToken()
            ->postJson('/api/sunny/beitraege', $this->entwurfDaten(['hero_image_url' => 'https://8.8.8.8/foto.jpg']))
            ->assertCreated()
            ->json('id');

        $pfad = Post::find($id)->hero_image;
        $this->angelegteDateien[] = $pfad;

        // uploads/ und nicht medien/: auf dem Server überlebt nur das Volume.
        $this->assertStringStartsWith('uploads/blog/fuenf-ideen-fuer-ki-im-handwerk-', $pfad);
        $this->assertFileExists(public_path($pfad));
        $this->assertSame(1600, getimagesize(public_path($pfad))[0]);
    }

    public function test_bilder_aus_internen_netzen_werden_nicht_geholt(): void
    {
        Http::fake();

        foreach (['http://127.0.0.1/bild.jpg', 'http://10.0.0.5/bild.jpg', 'file:///etc/passwd', 'http://192.168.1.1/x.png'] as $adresse) {
            $this->mitToken()
                ->postJson('/api/sunny/beitraege', $this->entwurfDaten(['hero_image_url' => $adresse]))
                ->assertJsonValidationErrors(['hero_image_url']);
        }

        Http::assertNothingSent();
        $this->assertSame(0, Post::count());
    }

    public function test_kein_bild_unter_der_adresse(): void
    {
        Http::fake(['8.8.8.8/*' => Http::response('<html>kein Bild</html>', 200, ['Content-Type' => 'image/jpeg'])]);

        $this->mitToken()
            ->postJson('/api/sunny/beitraege', $this->entwurfDaten(['hero_image_url' => 'https://8.8.8.8/seite']))
            ->assertJsonValidationErrors(['hero_image_url']);

        $this->assertSame(0, Post::count());
    }

    public function test_rate_limit(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->mitToken()->getJson('/api/sunny/kategorien')->assertOk();
        }

        $this->mitToken()->getJson('/api/sunny/kategorien')->assertStatus(429);
    }
}
