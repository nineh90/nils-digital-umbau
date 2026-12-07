<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Holt ein Beitragsbild von einer Adresse, die Sunny mitschickt.
 *
 * Die Adresse kommt von außen, der Abruf aber vom Server – mitten im
 * Docker-Netz, in dem auch n8n, das Ticketsystem und die Datenbanken hängen.
 * Deshalb nur http(s), nur öffentliche Adressen und keine Weiterleitungen:
 * eine Weiterleitung könnte nach der Prüfung doch noch auf
 * http://ticketsystem/ zeigen.
 */
final class BildAbruf
{
    public const MAX_BYTES = 10 * 1024 * 1024;

    private const ENDUNGEN = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /**
     * Lädt herunter und legt wie die Bildfelder der Redaktion ab
     * (MedienAblage: längste Kante 1600 px, lesbarer Name).
     *
     * Ziel ist uploads/blog und nicht medien/blog: das Bild entsteht auf dem
     * Server, und dort überlebt nur public/uploads (Volume) den nächsten
     * Deploy. medien/ wird bei jedem Bau aus dem Repo neu geschrieben.
     *
     * @throws InvalidArgumentException mit einer Meldung für Sunny
     */
    public static function holen(string $adresse, string $titel): string
    {
        self::pruefeAdresse($adresse);

        $antwort = Http::timeout(20)
            ->withoutRedirecting()
            ->withHeaders(['Accept' => 'image/*'])
            ->get($adresse);

        if (! $antwort->successful()) {
            throw new InvalidArgumentException("Das Bild ließ sich nicht laden (HTTP {$antwort->status()}).");
        }

        $inhalt = $antwort->body();

        if (strlen($inhalt) === 0 || strlen($inhalt) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Das Bild ist leer oder größer als 10 MB.');
        }

        // Dem mitgeschickten Content-Type wird nicht geglaubt, nur dem Inhalt.
        $typ = (new \finfo(FILEINFO_MIME_TYPE))->buffer($inhalt);
        $endung = self::ENDUNGEN[$typ] ?? null;

        if (! $endung) {
            throw new InvalidArgumentException('Unter der Adresse liegt kein JPEG, PNG, WebP oder GIF.');
        }

        $temp = tempnam(sys_get_temp_dir(), 'sunny');
        file_put_contents($temp, $inhalt);

        try {
            $datei = new UploadedFile($temp, Str::slug($titel, '-', 'de').'.'.$endung, $typ, null, true);

            return MedienAblage::speichern($datei, 'uploads/blog');
        } finally {
            @unlink($temp);
        }
    }

    private static function pruefeAdresse(string $adresse): void
    {
        $teile = parse_url($adresse);
        $schema = strtolower($teile['scheme'] ?? '');
        $host = trim($teile['host'] ?? '', '[]');

        if (! in_array($schema, ['http', 'https'], true) || $host === '') {
            throw new InvalidArgumentException('hero_image_url muss eine http- oder https-Adresse sein.');
        }

        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);

        if ($ips === []) {
            throw new InvalidArgumentException('Der Server des Bildes ist nicht auffindbar.');
        }

        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new InvalidArgumentException('Bilder aus internen Netzen werden nicht abgerufen.');
            }
        }
    }
}
