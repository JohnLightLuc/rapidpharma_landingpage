<?php

/*
| Configuration publique et secrète de la landing page.
| Les SECRETS (clé Turnstile secrète, identifiants SMTP) ne sont lus que côté serveur, depuis .env.
| Seuls des identifiants PUBLICS (ID de mesure GA4, clé de site Turnstile, URL des stores) sont envoyés au navigateur.
*/
return [
    'contact_email' => env('CONTACT_EMAIL', 'contact@rapidpharma.ci'),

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
