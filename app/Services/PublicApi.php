<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Appels publics à l'API RapidPharma. La page doit toujours s'afficher, même si l'API ne répond pas. */
class PublicApi
{
    /** Tarifs réglés dans le back office : 10 min en cache, puis la dernière réponse connue, puis les valeurs par défaut. */
    public function pricing(): array
    {
        return Cache::remember('api.pricing', now()->addMinutes(10), function () {
            $pricing = $this->get('public/pricing');
            if ($pricing === null) {
                return Cache::get('api.pricing.last', config('rapidpharma.pricing_fallback'));
            }
            Cache::forever('api.pricing.last', $pricing);

            return $pricing;
        });
    }

    /**
     * Pharmacies de garde ou box de collecte, les plus proches d'abord. Position arrondie à 1 km :
     * les visiteurs d'un même quartier partagent la réponse en cache.
     *
     * @return array{data: array, published_at?: string|null}|null null si l'API ne répond pas
     */
    public function nearby(string $kind, ?float $lat, ?float $lng, ?string $q): ?array
    {
        $query = array_filter([
            'lat' => $lat === null ? null : round($lat, 2),
            'lng' => $lng === null ? null : round($lng, 2),
            'q' => $q,
        ], fn ($value) => $value !== null && $value !== '');
        $key = 'api.'.$kind.'.'.md5(json_encode($query));

        if ($cached = Cache::get($key)) {
            return $cached;
        }
        $found = $this->get($kind === 'garde' ? 'public/garde' : 'public/boxes', $query, whole: true);
        if ($found !== null) {
            Cache::put($key, $found, now()->addMinutes(2));
        }

        return $found;
    }

    /**
     * Dépose un message de contact dans le back office (clé LANDING_API_KEY).
     *
     * @return string|null référence du message, null si l'API ne l'a pas enregistré
     */
    public function contact(string $name, string $contact, ?string $profile, string $message): ?string
    {
        if (! $key = config('rapidpharma.api.key')) {
            return null;
        }
        try {
            $response = Http::acceptJson()->timeout(config('rapidpharma.api.timeout'))->withHeaders(['X-Landing-Key' => $key])
                ->post(config('rapidpharma.api.url').'/public/contact', ['name' => $name, 'contact' => $contact, 'profile' => $profile, 'message' => $message]);
        } catch (\Throwable $e) {
            Log::warning('Message de contact non enregistré dans le back office', ['error' => $e->getMessage()]);

            return null;
        }
        if (! $response->successful()) {
            Log::warning('Message de contact refusé par l\'API', ['status' => $response->status(), 'error' => $response->json('error')]);

            return null;
        }

        return $response->json('data.ref');
    }

    private function get(string $path, array $query = [], bool $whole = false): ?array
    {
        try {
            $response = Http::acceptJson()->timeout(config('rapidpharma.api.timeout'))->get(config('rapidpharma.api.url').'/'.$path, $query);
        } catch (\Throwable $e) { // réseau, délai dépassé, réponse illisible : la page s'affiche quand même
            Log::warning('API RapidPharma injoignable', ['path' => $path, 'error' => $e->getMessage()]);

            return null;
        }
        $body = $response->successful() ? $response->json($whole ? null : 'data') : null;
        if (! is_array($body)) {
            Log::warning('API RapidPharma en erreur', ['path' => $path, 'status' => $response->status()]);

            return null;
        }

        return $body;
    }
}
