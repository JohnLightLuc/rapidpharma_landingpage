<?php

/*
| Configuration publique et secrète de la landing page.
| Les SECRETS (clé Turnstile secrète, identifiants SMTP) ne sont lus que côté serveur, depuis .env.
| Seuls des identifiants PUBLICS (ID de mesure GA4, clé de site Turnstile, URL des stores) sont envoyés au navigateur.
*/
return [
    'contact_email' => env('CONTACT_EMAIL', 'contact@rapidpharma.ci'),

    // API RapidPharma : tarifs, pharmacies de garde et box de collecte (appels publics, sans compte).
    'api' => [
        'url' => rtrim(env('API_URL', 'https://api-rapidpharma.adjemin.com'), '/').'/api/v1',
        'timeout' => (int) env('API_TIMEOUT', 5),
        'key' => env('LANDING_API_KEY'), // SECRET : dépôt des messages de contact dans le back office
    ],

    // Tarifs affichés si l'API ne répond pas et qu'aucune réponse n'est encore en cache.
    'pricing_fallback' => [
        'search_price' => 100,
        'reservation' => ['enabled' => true, 'fee' => 100, 'pharmacy_share' => 30, 'hold_hours' => 4],
        'plans' => [
            ['key' => 'mensuel', 'label' => 'Mensuel', 'price' => 500, 'months' => 1, 'services' => ['Recherches illimitées', 'Discussion avec un pharmacien']],
            ['key' => 'trimestriel', 'label' => 'Trimestriel', 'price' => 1250, 'months' => 3, 'services' => ['Recherches illimitées', 'Discussion avec un pharmacien']],
            ['key' => 'annuel', 'label' => 'Annuel', 'price' => 4000, 'months' => 12, 'services' => ['Recherches illimitées', 'Discussion avec un pharmacien', 'Rappels de médication', 'Boîte à pharmacie et box de collecte', 'Rendez-vous médicaux']],
        ],
    ],

    'urls' => [
        'web_app' => env('PHARMACIE_WEB_URL', 'https://pharmacie.rapidpharma.ci'),
        'client_play' => env('CLIENT_PLAY_URL', 'https://play.google.com/store/apps/details?id=ci.rapidpharma.client'),
        'client_appstore' => env('CLIENT_APPSTORE_URL', 'https://apps.apple.com/ci/app/rapidpharma/id0000000000'),
        'pharma_play' => env('PHARMA_PLAY_URL', 'https://play.google.com/store/apps/details?id=ci.rapidpharma.pharmacie'),
        'pharma_appstore' => env('PHARMA_APPSTORE_URL', 'https://apps.apple.com/ci/app/rapidpharma-pharmacie/id0000000001'),
    ],

    'analytics' => [
        'ga4_id' => env('GA4_MEASUREMENT_ID', ''), // public, ex. G-ABCDE12345
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY', ''),     // public
        'secret_key' => env('TURNSTILE_SECRET_KEY', ''), // SECRET : jamais dans une vue
    ],

    'force_https' => env('FORCE_HTTPS', true),
];
