# Architecture de navigation · Landing page

```
/                       Landing (une page, ancres)
├─ #top                 Accroche ── [Télécharger] · Découvrir le concept
├─ #concept             Produit indisponible → code → officines à proximité
├─ #fonctionnement      4 étapes
├─ #services            Rappel de médication · Rendez-vous · Boîte à pharmacie
├─ Box de collecte      Les périmés ne finissent plus à la poubelle
├─ #pharmacies          Inscrire mon officine (→ formulaire) · Espace Pharmacie web ↗
├─ #tarifs              Recherche · Frais de réservation · Abonnements
├─ #faq                 Questions fréquentes
├─ #telecharger         Stores patient et pharmacie ↗ · Pharmacie web ↗ · Installer
├─ #contact             Pied de page ── Mentions légales · Confidentialité · CGU · Cookies
└─ #contact-form        Fenêtre Contact (bouton flottant)
/mentions-legales       #mentions · #confidentialite · #cgu · #cookies
/offline                Repli PWA
* (autre URL)           404 ── Retour à l'accueil · FAQ
```

## Éléments persistants
En-tête collant (logo, menu, « Télécharger l'app ») · bouton « Contact » flottant · bouton « Remonter » · bandeau cookies (1re visite).

## Parcours
| # | Visiteur | Parcours |
|---|---|---|
| P1 | Patient découvrant | Accroche → Concept → Comment ça marche → Télécharger |
| P2 | Patient pressé | Accroche → Télécharger |
| P3 | Suivi santé | Services → Box → Télécharger |
| P4 | Pharmacien | Pharmacies → Inscrire mon officine → formulaire → confirmation |
| P5 | Pharmacien inscrit | Pharmacies → Espace Pharmacie web |
| P6 | Hésitant | Tarifs → FAQ → Contact |
| P7 | Lien erroné | 404 → Accueil |
| P8 | Données personnelles | Pied de page → Confidentialité / Cookies |
