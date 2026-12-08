<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        // Pas de cache public : la page contient un jeton CSRF et les messages du formulaire.
        $response = response()->view('landing');

        // Saisie ou confirmation affichée : ne rien garder, y compris dans le cache hors ligne (sw.js).
        if (session()->has('errors') || session()->has('contact_ok')) {
            $response->header('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
