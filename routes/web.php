<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NearbyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::view('/mentions-legales', 'legal')->name('legal');
Route::redirect('/confidentialite', '/mentions-legales#confidentialite', 301);
Route::redirect('/cgu', '/mentions-legales#cgu', 301);
Route::view('/offline', 'offline')->name('offline');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1') // 5 envois par minute et par IP
    ->name('contact');

// Pharmacies de garde et box de collecte (JSON, lu par la section « Près de chez vous »)
Route::get('/a-proximite/{kind}', NearbyController::class)
    ->whereIn('kind', ['garde', 'box'])
    ->middleware('throttle:20,1')
    ->name('nearby');

Route::get('/sitemap.xml', function () {
    $pages = [
        ['loc' => route('landing'), 'priority' => '1.0', 'freq' => 'weekly'],
        ['loc' => route('legal'), 'priority' => '0.3', 'freq' => 'yearly'],
    ];

    return response()->view('sitemap', ['pages' => $pages, 'lastmod' => '2026-11-15'])
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $body = app()->isProduction()
        ? "User-agent: *\nAllow: /\nDisallow: /offline\nDisallow: /contact\n\nSitemap: ".route('sitemap')."\n"
        : "User-agent: *\nDisallow: /\n"; // préproduction : non indexée

    return response($body)->header('Content-Type', 'text/plain; charset=UTF-8');
});
