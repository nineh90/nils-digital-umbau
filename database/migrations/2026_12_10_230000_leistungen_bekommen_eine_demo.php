<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Eine Leistung kann auf eine Demo zeigen (NID-85).
 *
 * „Onepager" oder „zwei bis vier Seiten" sagt Kunden wenig. Unter /demo
 * steht deshalb für jedes Website-Paket eine Seite für einen erfundenen
 * Betrieb, und die Leistungsseite verlinkt sie am Paket. Der Verweis steht
 * am Datensatz, damit die Redaktion ihn ändern oder entfernen kann.
 *
 * Die Werte für die drei Pakete setzt die Migration selbst – über die
 * Kennung, weil die IDs lokal und auf dem Server nicht gleich sein müssen.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('demo_url')->nullable()->after('subscription_includes');
        });

        foreach ([
            'basic-website' => '/demo/onepager',
            'standard-website' => '/demo/standard',
            'pro-website' => '/demo/pro',
        ] as $slug => $adresse) {
            DB::table('services')->where('slug', $slug)->update(['demo_url' => $adresse]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('demo_url');
        });
    }
};
