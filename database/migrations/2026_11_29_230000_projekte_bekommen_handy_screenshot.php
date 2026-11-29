<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Ein zweiter Screenshot je Projekt, hochkant vom Handy.
 *
 * Auf dem Handy fliegt man im Hero in die Kundenseite hinein, bis sie den
 * Bildschirm füllt. Mit dem Desktop-Screenshot geht das nicht: ein Bild im
 * Querformat auf einen Bildschirm im Hochformat aufgezogen zeigt nur einen
 * schmalen, unscharfen Streifen. Der Handy-Screenshot hat dagegen dasselbe
 * Format wie der Bildschirm, auf dem er erscheint.
 *
 * Optional: ohne ihn steht das Projekt auf dem Handy einfach nicht im Flug.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('image_mobile')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('image_mobile');
        });
    }
};
