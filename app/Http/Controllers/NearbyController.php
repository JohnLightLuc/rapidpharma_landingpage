<?php

namespace App\Http\Controllers;

use App\Services\PublicApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Pharmacies de garde et box de collecte autour du visiteur, lues dans l'API RapidPharma. */
class NearbyController extends Controller
{
    public function __invoke(Request $request, PublicApi $api, string $kind): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['nullable', 'required_with:lng', 'numeric', 'between:4,11'],
            'lng' => ['nullable', 'required_with:lat', 'numeric', 'between:-9,-2'],
            'q' => ['nullable', 'string', 'max:80'],
        ], [
            'lat.between' => "Cette recherche ne couvre que la Côte d'Ivoire.",
            'lng.between' => "Cette recherche ne couvre que la Côte d'Ivoire.",
        ]);

        $found = $api->nearby($kind, isset($data['lat']) ? (float) $data['lat'] : null, isset($data['lng']) ? (float) $data['lng'] : null, $data['q'] ?? null);
        if ($found === null) {
            return response()->json(['message' => 'La recherche est momentanément indisponible. Réessayez dans quelques minutes.'], 503);
        }

        return response()->json($found)->header('Cache-Control', 'no-store');
    }
}
