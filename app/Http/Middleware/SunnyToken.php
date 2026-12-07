<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Schlüssel für Sunnys Schnittstelle (BLOG_API_TOKEN).
 *
 * Ein einziger fester Token statt Sanctum: es gibt genau einen Aufrufer
 * (n8n auf demselben Server), keine Benutzer und nichts zu widerrufen außer
 * dem Wert selbst. Ist er leer, bleibt die Schnittstelle zu – ein vergessener
 * Eintrag in deploy/.env darf nie heißen, dass jeder hineinkommt.
 *
 * hash_equals, damit sich der Token nicht Zeichen für Zeichen über die
 * Antwortzeit erraten lässt.
 */
class SunnyToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $erwartet = (string) config('services.sunny.token');
        $gesendet = (string) $request->bearerToken();

        if ($erwartet === '' || $gesendet === '' || ! hash_equals($erwartet, $gesendet)) {
            return response()->json(['message' => 'Kein gültiger Token.'], 401);
        }

        return $next($request);
    }
}
