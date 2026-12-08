# Audit qualité, sécurité et SEO · Landing page

Mise à jour : 15 novembre 2026.

| Point | Mise en œuvre | Fichiers |
|---|---|---|
| Pages légales | `/mentions-legales` : mentions légales, confidentialité, CGU, cookies. `/confidentialite` et `/cgu` redirigent vers la section. Champs « [à compléter] » : capital, RCCM, gérant, hébergeur. | `legal.blade.php`, `routes/web.php` |
| Secrets hors du front-end | Clé secrète Turnstile et SMTP lus uniquement côté serveur depuis `.env` (non versionné). Le navigateur ne reçoit que des identifiants publics (ID GA4, clé de site Turnstile, URL des stores). | `config/rapidpharma.php`, `.env.example` |
| HTTPS forcé | Redirection 301 (.htaccess + middleware), `URL::forceScheme('https')`, HSTS 1 an, `upgrade-insecure-requests`. | `ForceHttps.php`, `AppServiceProvider.php`, `.htaccess` |
| En-têtes de sécurité | CSP, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, y compris sur les pages d'erreur. | `SecurityHeaders.php` |
| Consentement cookies | Bandeau Accepter / Refuser, choix gardé 6 mois, rouvrable via « Cookies » en pied de page. Aucune mesure avant accord ; un refus ultérieur arrête la mesure et supprime ses cookies. | `landing.blade.php`, `site.js` |
| Mesure d'audience | Google Analytics 4 (IP anonymisée) après consentement. Événements `cta_click` et `generate_lead`. Renseigner `GA4_MEASUREMENT_ID`. | `site.js` |
| Titres et descriptions | Titre et description uniques par page, URL canonique, données structurées Organization. | vues Blade |
| Aperçu réseaux sociaux | Image 1200 × 630 (144 Ko), Open Graph + Twitter. | `assets/img/og-image.jpg` |
| Favicon | `favicon.ico` (16/32/48), PNG 16 et 32, icône Apple, icônes PWA. | `public/` |
| Sitemap et robots | `/sitemap.xml` et `/robots.txt` générés ; préproduction non indexée. | `routes/web.php` |
| Textes alternatifs | Toutes les captures ont un `alt` descriptif ; logos décoratifs en `alt=""`. | |
| Compression des images | 11 captures redimensionnées et recompressées : 1 827 → 1 285 Ko. Logo 47 → 10 Ko, symbole 29 → 7 Ko. Illustration inutilisée (2,2 Mo) supprimée. | `assets/img/` |
| Vitesse | Police d'icônes limitée aux icônes utilisées, `width`/`height` sur les images, chargement différé, image principale prioritaire, scripts `defer`, gzip, images en cache 1 an, CSS et JS revérifiés à chaque visite, service worker. | |
| Contraste | Texte blanc sur orange (2,5:1) remplacé par du texte foncé (6,1:1) ; envoi en vert (4,9:1). | |
| Mobile et tablette | Grilles fluides, pas de défilement horizontal, cibles ≥ 44 px, focus visible, animations réduites si demandé. | `landing.css` |
| Page 404 | Page personnalisée. | `errors/404.blade.php` |
| Liens cassés | Stores, espace Pharmacie web, pages légales, « Inscrire mon officine » branchés. URL des stores à confirmer (`.env`). | |
| Validation du formulaire | Navigateur (messages en ligne) + serveur (`ContactRequest`), consentement obligatoire. | |
| Anti-spam | Pot de miel, piège temporel chiffré (3 s à 2 h), 5 envois/min/IP, Turnstile en option. | `ContactController.php` |
| Un seul appel à l'action | Seul « Télécharger » est en orange plein. | |

## Mesurer la vitesse après mise en ligne

1. https://pagespeed.web.dev, URL de production, mobile puis ordinateur.
2. Objectifs : LCP < 2,5 s, CLS < 0,1, INP < 200 ms.
3. Gain supplémentaire possible : convertir les captures en WebP (`cwebp -q 78`).
