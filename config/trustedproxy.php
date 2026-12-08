<?php

/*
| Proxys dont les en-têtes X-Forwarded-* (adresse IP du visiteur, HTTPS) sont crus.
| Par défaut : réseau privé seulement (proxy sur le même serveur, répartiteur interne, Docker).
| Derrière un CDN public, ajouter ses plages d'adresses dans TRUSTED_PROXIES, séparées par des virgules.
| Ne pas mettre « * » si le serveur est joignable directement : la limite d'envois par IP serait contournable.
*/
return [
    'proxies' => env('TRUSTED_PROXIES') ?: 'private_ranges',
];
