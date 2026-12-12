# Architecture fonctionnelle · Landing page

```
Navigateur (mobile · tablette · ordinateur)
 ├─ landing.blade.php ── landing.css · landing.js (animations, PWA) · site.js (cookies, GA4, formulaire)
 ├─ legal.blade.php       Mentions légales · Confidentialité · CGU · Cookies
 ├─ errors/404.blade.php  Page introuvable
 ├─ offline.blade.php     Repli hors ligne
 └─ sw.js + manifest      Installation PWA, cache
                │
Laravel 13
 ├─ Middleware : ForceHttps → SecurityHeaders (CSP, HSTS…)
 ├─ GET  /                 LandingController@index
 ├─ POST /contact          ContactController@store (throttle 5/min)
 │     ContactRequest → pot de miel → piège temporel → Turnstile? → Mail
 ├─ /mentions-legales · /confidentialite (301) · /cgu (301) · /offline
 └─ /sitemap.xml · /robots.txt
                │
Externes : SMTP · GA4 (après consentement) · Turnstile (option) · Google Fonts · stores
```

## Flux Contact
1. Ouverture : bouton flottant « Contact », « Inscrire mon officine » ou pied de page.
2. Validation dans le navigateur, puis côté serveur.
3. Contrôles anti-spam, puis deux envois : l'API (`POST public/contact`, clé `LANDING_API_KEY`), qui range le message dans « Messages du site » du back office, et l'e-mail à `CONTACT_EMAIL`, avec la référence du message. Un seul envoi réussi suffit pour confirmer au visiteur ; sinon, erreur avec saisie conservée.

## Flux Consentement
Première visite → bandeau → Accepter (GA4) / Refuser → mémorisé 6 mois → « Cookies » pour rouvrir.

## PWA
Manifeste, icônes 192/512/maskable ; service worker : réseau d'abord pour les pages (repli `/offline`), le CSS et le JS ; cache d'abord pour les images et polices ; mesure d'audience jamais en cache.

## Configuration (.env)
| Clé | Nature |
|---|---|
| `MAIL_*`, `TURNSTILE_SECRET_KEY`, `LANDING_API_KEY` | Secret |
| `API_URL`, `API_TIMEOUT` | Public |
| `TURNSTILE_SITE_KEY`, `GA4_MEASUREMENT_ID`, URL des stores | Public |
