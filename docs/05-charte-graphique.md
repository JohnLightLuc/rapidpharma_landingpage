# Charte graphique (landing)

Identique aux applications RapidPharma.

| Rôle | Valeur |
|---|---|
| Vert profond (sections sombres, titres) | #0A4A40 |
| Vert principal (boutons, icônes) | #0B7A68 |
| Vert clair (fonds de pastilles) | #E3F2EE |
| Orange (action principale, accents) | #F28A1E |
| Encre / texte secondaire | #14292F / #3E5257 |
| Fond de page | #F6F9F8 |
| Pied de page, section Pharmacies | #0F1B1E |

- Typographie : **Poppins** 400 / 500 / 600 / 700. Titres : `clamp(28px, 3.8vw, 44px)`, accroche jusqu'à 64 px.
- Icônes : **Material Symbols Rounded**.
- Rayons : 16 px (boutons), 18–24 px (cartes), 36–40 px (grands encarts).
- Logo : `public/assets/img/logo-horizontal.png` ; symbole : `symbole.png`.


## Logo et fichiers
| Fichier | Usage |
|---|---|
| `docs/charte/logo-horizontal.png` | Logo principal haute définition |
| `docs/charte/symbole.png` | Symbole (icônes, favicon) |
| `docs/charte/og-image.jpg` | Partage réseaux sociaux 1200 × 630 |
| `public/assets/img/` | Versions optimisées web |
| `public/favicon*`, `public/assets/icons/` | Favicons, icônes PWA |

Zone de protection : la hauteur du symbole. Hauteur minimale : 24 px.

## Pictogrammes (Material Symbols Rounded)
| Concept | Icône |
|---|---|
| Code de recherche | `pin`, `qr_code_2` |
| Officine | `local_pharmacy` |
| Se rendre sur place | `directions_walk` |
| Rappel / Rendez-vous / Boîte | `alarm` / `event` / `inventory` |
| Box de collecte | `recycling` |
| Contact / Télécharger / Remonter | `chat` / `download` / `arrow_upward` |
| Cookies / pages légales | `cookie` / `gavel`, `shield_lock`, `description` |

## Contraste (WCAG AA)
Encre #14292F sur orange : 6,1:1 · blanc sur vert #0B7A68 : 4,9:1 · vert sur fond #F6F9F8 : 5,0:1. Blanc sur orange (2,5:1) interdit.
