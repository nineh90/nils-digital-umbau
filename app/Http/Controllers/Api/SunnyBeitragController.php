<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Support\BildAbruf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Beitragsentwürfe für Sunny (über n8n).
 *
 * Sunny darf schreiben, aber nie veröffentlichen. Das ist hier nicht über
 * eine Berechtigung gelöst, die man falsch setzen könnte, sondern über das,
 * was es nicht gibt: keinen Endpunkt zum Veröffentlichen oder Löschen, kein
 * Feld status oder published_at (beide werden mit 422 abgewiesen), und
 * Änderungen nur, solange der Beitrag ein Entwurf ist. Veröffentlicht wird
 * ausschließlich in der Redaktion auf /admin.
 */
class SunnyBeitragController extends Controller
{
    /** Wie lange der Vorschau-Link aus Telegram heraus funktioniert. */
    public const VORSCHAU_TAGE = 7;

    public function kategorien(): JsonResponse
    {
        return response()->json([
            'data' => Category::orderBy('name')->get(['id', 'slug', 'name']),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $werte = $request->validate([
            'status' => ['nullable', 'in:draft,published'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $beitraege = Post::query()
            ->when($werte['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit($werte['limit'] ?? 20)
            ->get();

        return response()->json([
            'data' => $beitraege->map(fn (Post $post) => $this->kurz($post))->values(),
        ]);
    }

    public function anlegen(Request $request): JsonResponse
    {
        $werte = $request->validate($this->regeln(neu: true));

        $post = new Post([
            'title' => $werte['title'],
            'teaser' => $werte['teaser'],
            'content' => $werte['content'],
            'category_id' => $werte['category_id'] ?? null,
            'slug' => $this->freierSlug($werte['title']),
            'status' => 'draft',
            'published_at' => null,
        ]);

        if (! empty($werte['hero_image_url'])) {
            $post->hero_image = $this->bild($werte['hero_image_url'], $werte['title']);
        }

        $post->save();

        return response()->json($this->kurz($post), 201);
    }

    public function aendern(Request $request, Post $post): JsonResponse
    {
        if ($post->status !== 'draft') {
            return response()->json([
                'message' => 'Der Beitrag ist kein Entwurf mehr und lässt sich über die Schnittstelle nicht ändern.',
            ], 403);
        }

        $werte = $request->validate($this->regeln(neu: false));

        foreach (['title', 'teaser', 'content'] as $feld) {
            if (array_key_exists($feld, $werte)) {
                $post->{$feld} = $werte[$feld];
            }
        }

        if (array_key_exists('category_id', $werte)) {
            $post->category_id = $werte['category_id'];
        }

        // Solange niemand den Beitrag gesehen hat, folgt die Adresse dem
        // Titel. Der Vorschau-Link hängt an der id und bleibt gültig.
        if ($post->isDirty('title')) {
            $post->slug = $this->freierSlug($post->title, $post->id);
        }

        if (! empty($werte['hero_image_url'])) {
            $post->hero_image = $this->bild($werte['hero_image_url'], $post->title);
        }

        $post->save();

        return response()->json($this->kurz($post));
    }

    /** @return array<string, mixed> */
    private function regeln(bool $neu): array
    {
        $pflicht = $neu ? 'required' : 'sometimes';

        return [
            'title' => [$pflicht, 'string', 'max:150'],
            'teaser' => [$pflicht, 'string', 'max:300'],
            'content' => [$pflicht, 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'hero_image_url' => ['nullable', 'string', 'max:2000'],
            // Ausdrücklich abgewiesen statt still übergangen: Sunny soll
            // merken, dass sie das nicht kann, und es nicht für erledigt halten.
            'status' => ['prohibited'],
            'published_at' => ['prohibited'],
            'slug' => ['prohibited'],
            'hero_image' => ['prohibited'],
        ];
    }

    private function bild(string $adresse, string $titel): string
    {
        try {
            return BildAbruf::holen($adresse, $titel);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['hero_image_url' => $e->getMessage()]);
        }
    }

    /** Wie im Redaktionsformular, plus Zähler bei Gleichstand. */
    private function freierSlug(string $titel, ?int $ausser = null): string
    {
        $basis = Str::slug(str_replace('.', '-', $titel), '-', 'de') ?: 'entwurf';
        $slug = $basis;

        for ($n = 2; Post::where('slug', $slug)->when($ausser, fn ($q) => $q->whereKeyNot($ausser))->exists(); $n++) {
            $slug = "{$basis}-{$n}";
        }

        return $slug;
    }

    /** @return array<string, mixed> */
    private function kurz(Post $post): array
    {
        return [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => $post->title,
            'status' => $post->status,
            'category_id' => $post->category_id,
            'published_at' => $post->published_at?->toIso8601String(),
            'url' => $post->status === 'published' ? self::oeffentlich(route('blog.show', $post, false)) : null,
            'vorschau_url' => self::vorschauLink($post),
            'vorschau_gueltig_bis' => now()->addDays(self::VORSCHAU_TAGE)->toIso8601String(),
        ];
    }

    /**
     * Signierter Vorschau-Link, der ohne Anmeldung öffnet.
     *
     * Relativ signiert und mit APP_URL davor: n8n ruft über das Docker-Netz
     * (http://nils-digital-web) auf, absolut signiert stünde dieser Name im
     * Link, und Nils könnte ihn auf dem Handy nicht öffnen.
     */
    public static function vorschauLink(Post $post): string
    {
        return self::oeffentlich(URL::temporarySignedRoute(
            'blog.vorschau.link',
            now()->addDays(self::VORSCHAU_TAGE),
            ['post' => $post->id],
            absolute: false,
        ));
    }

    /** Relativer Pfad mit der öffentlichen Adresse davor, nie dem Containernamen. */
    private static function oeffentlich(string $pfad): string
    {
        return rtrim((string) config('app.url'), '/').$pfad;
    }
}
