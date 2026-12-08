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


Page de présentation publique de RapidPharma : concept, fonctionnement en 4 étapes, offre patients, offre pharmacies, box de collecte, tarifs, FAQ, téléchargement.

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
| `routes/web.php` | `/`, `/mentions-legales`, `/contact`, `/offline`, `/sitemap.xml`, `/robots.txt` |
| `resources/views/legal.blade.php` | Mentions légales, confidentialité, CGU, cookies |
| `resources/views/errors/404.blade.php` | Page 404 |
| `app/Http/Controllers/ContactController.php` | Contact + anti-spam |
| `app/Http/Middleware/` | HTTPS forcé, en-têtes de sécurité |
| `config/rapidpharma.php` | Paramètres (secrets via `.env`) |
| `public/assets/js/site.js` | Cookies, audience, validation |
| `app/Http/Controllers/LandingController.php` | Rendu de la page |
| `resources/views/landing.blade.php` | Page complète |
| `resources/views/offline.blade.php` | Page hors ligne |
| `public/manifest.webmanifest` | Manifeste PWA |
| `public/sw.js` | Service worker |
| `public/assets/css/landing.css` | Réinitialisations, animations, ajustements responsive |
| `public/assets/js/landing.js` | Survols, enregistrement du service worker, installation |
| `public/assets/img/` | Logo, symbole, illustration |
| `public/assets/icons/` | Icônes PWA |
| `docs/` | Structure de la page, charte, maquette |

## À compléter avant mise en ligne

- Liens Google Play et App Store (`href="#"` dans la section Télécharger).
- Pages Mentions légales, Confidentialité, CGU.
- Image de partage `public/assets/img/og-image.png` (1200×630).


## Qualité, sécurité et SEO

Voir [docs/audit-qualite.md](docs/audit-qualite.md). Copier `.env.example` en `.env` puis renseigner SMTP, GA4 et, si souhaité, Turnstile.
