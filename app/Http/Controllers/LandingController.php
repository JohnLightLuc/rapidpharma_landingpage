<?php

namespace App\Http\Controllers;

use App\Services\PublicApi;

class LandingController extends Controller
{
    public function index(PublicApi $api)
    {
        // Pas de cache public : la page contient un jeton CSRF et les messages du formulaire.
        $response = response()->view('landing', ['pricing' => $api->pricing()]);

        // Saisie ou confirmation affichée : ne rien garder, y compris dans le cache hors ligne (sw.js).
        if (session()->has('errors') || session()->has('contact_ok')) {
            $response->header('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
