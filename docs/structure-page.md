# Structure de la landing page

| # | Section (ancre) | Contenu | Action principale |
|---|---|---|---|
| 1 | En-tête collant | Logo, menu (défilement horizontal sur mobile), Installer, Télécharger | Télécharger l'app |
| 2 | Accroche | « Demandez un code. Trouvez-le dans l'officine la plus proche. » ; réassurance (code 24 h, usage unique, officines à proximité) ; maquette des réponses + code | Télécharger / Découvrir le concept |
| 3 | Le concept `#concept` | Scénario : en pharmacie, produit indisponible → code de recherche → réponses des officines à proximité → achat dans la plus proche ; carte du code (24 h, usage unique) | — |
| 4 | Comment ça marche `#fonctionnement` | 4 étapes : demander un code, lancer la recherche, recevoir les réponses, se rendre sur place | — |
| 5 | Services `#services` | Rappel de médication, Rendez-vous, Boîte à pharmacie | — |
| 6 | Box de collecte | Alerte périmé → scan du QR → dépôt tracé | — |
| 7 | Pharmacies `#pharmacies` | Requêtes, codes, mises de côté, équipe, box, prises en charge ; 30 % des frais de réservation ; web + mobile synchronisés | Inscrire mon officine |
| 8 | Tarifs `#tarifs` | Recherche 100 F (recréditée sans réponse), frais de réservation 100 F (pas un acompte, non remboursable), abonnements 500 / 1 250 / 4 000 F ; moyens de paiement | — |
| 9 | FAQ `#faq` | 5 questions (accordéons natifs) | — |
| 10 | Télécharger `#telecharger` | Google Play, App Store, version web installable | Installer |
| 11 | Pied de page `#contact` | Liens, contact, mentions | — |

## Points de rupture

Aucun point de rupture fixe : chaque grille utilise `repeat(auto-fit, minmax(min(100%, Npx), 1fr))`. Seul ajustement : sous 720 px, la colonne de texte de la section Pharmacies cesse d'être collante.
