<?php

use App\Http\Controllers\Api\SunnyBeitragController;
use App\Http\Middleware\SunnyToken;
use Illuminate\Support\Facades\Route;

/*
 * Sunnys Schnittstelle für Beitragsentwürfe.
 *
 * Erreichbar über das Docker-Netz (http://nils-digital-web/api/sunny/…) und
 * über die Domain – beides nur mit BLOG_API_TOKEN. Bewusst ohne Endpunkt zum
 * Veröffentlichen oder Löschen, siehe SunnyBeitragController.
 *
 * Das Limit (30 je Minute) gilt vor dem Token-Vergleich, damit auch
 * Rateversuche gebremst werden.
 */
Route::prefix('sunny')
    ->middleware(['throttle:30,1', SunnyToken::class])
    ->group(function () {
        Route::get('/kategorien', [SunnyBeitragController::class, 'kategorien']);
        Route::get('/beitraege', [SunnyBeitragController::class, 'index']);
        Route::post('/beitraege', [SunnyBeitragController::class, 'anlegen']);
        Route::patch('/beitraege/{post:id}', [SunnyBeitragController::class, 'aendern'])->whereNumber('post');
    });
