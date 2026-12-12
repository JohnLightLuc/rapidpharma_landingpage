# RapidPharma · Landing page (Laravel + PWA)

## Documentation
- [Vue d'ensemble](docs/00-vue-ensemble.md)
- [Règles métier](docs/01-regles-metier.md)
- [Architecture fonctionnelle](docs/02-architecture-fonctionnelle.md)
- [Architecture de navigation](docs/03-architecture-navigation.md)
- [Structure de la page](docs/structure-page.md)
- [Charte graphique, logo, pictogrammes](docs/05-charte-graphique.md)
- [Audit qualité, sécurité, SEO](docs/audit-qualite.md)
- [Maquettes HTML](docs/maquette/)


Page de présentation publique de RapidPharma : concept, fonctionnement en 4 étapes, offre patients, box de collecte, pharmacies de garde et box près de chez soi, offre pharmacies, tarifs, FAQ, téléchargement.

La page n'a pas de base de données. Les tarifs, les pharmacies de garde et les box viennent de l'API RapidPharma (`API_URL`), par ses appels publics : voir `rapidpharma_backend/docs/api-public.md`.

- **Responsive** sans framework CSS : `clamp()` pour les tailles, grilles `auto-fit` qui passent de 4 à 1 colonne ; testée de 320 px à 1920 px.
- **PWA installable** sur mobile, tablette et ordinateur : manifeste, icônes, service worker (pages en réseau d'abord avec repli hors ligne, CSS et JS aussi, images et polices en cache d'abord), page `/offline`, bouton « Installer » affiché quand le navigateur le permet.
- **Accessibilité** : HTML sémantique (`header`, `nav`, `main`, `section`, `ol`, `details`), focus visible, `prefers-reduced-motion` respecté.
- **Performance** : aucune dépendance JS, images en chargement différé, cache HTTP long sur les images.

## Installation

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan serve
```

PHP 8.3 ou plus récent est requis. En local, mettre `APP_ENV=local` et `APP_URL=http://127.0.0.1:8000` dans `.env` : avec `APP_ENV=production`, le site redirige vers HTTPS.

Tests : `composer test`.

Le service worker exige **HTTPS** en production (localhost est autorisé en développement).

## Fichiers

| Chemin | Rôle |
|---|---|
| `routes/web.php` | `/`, `/mentions-legales`, `/contact`, `/a-proximite/{garde\|box}`, `/offline`, `/sitemap.xml`, `/robots.txt` |
| `app/Services/PublicApi.php` | Appels à l'API : tarifs (10 min en cache, puis dernière réponse connue, puis valeurs par défaut), gardes et box (2 min en cache, position arrondie à 1 km) |
| `app/Http/Controllers/NearbyController.php` | Pharmacies de garde et box autour du visiteur (JSON) |
| `resources/views/legal.blade.php` | Mentions légales, confidentialité, CGU, cookies |
| `resources/views/errors/404.blade.php` | Page 404 |
| `app/Http/Controllers/ContactController.php` | Contact + anti-spam, envoi au back office et par e-mail |
| `app/Http/Middleware/` | HTTPS forcé, en-têtes de sécurité |
| `config/rapidpharma.php` | Paramètres (secrets via `.env`) |
| `public/assets/js/site.js` | Cookies, audience, validation |
| `app/Http/Controllers/LandingController.php` | Rendu de la page |
| `resources/views/landing.blade.php` | Page complète |
| `resources/views/offline.blade.php` | Page hors ligne |
| `public/manifest.webmanifest` | Manifeste PWA |
| `public/sw.js` | Service worker |
| `public/assets/css/landing.css` | Réinitialisations, animations, ajustements responsive |
| `public/assets/js/landing.js` | Survols, service worker, installation, recherche « Près de chez vous » |
| `public/assets/img/` | Logo, symbole, illustration |
| `public/assets/icons/` | Icônes PWA |
| `docs/` | Structure de la page, charte, maquette |

## À compléter avant mise en ligne

- Liens Google Play et App Store : `CLIENT_PLAY_URL`, `CLIENT_APPSTORE_URL`, `PHARMA_PLAY_URL`, `PHARMA_APPSTORE_URL`, une fois les applications publiées.
- Mentions légales : capital, RCCM, gérant et hébergeur de SKATCHI SARL (`[à compléter]` dans `legal.blade.php`).


## Qualité, sécurité et SEO

Voir [docs/audit-qualite.md](docs/audit-qualite.md). Copier `.env.example` en `.env` puis renseigner SMTP, GA4 et, si souhaité, Turnstile.
