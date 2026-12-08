# Règles métier présentées sur la landing

La landing **affiche** les règles métier sans les exécuter. Toute modification de tarif ou de délai doit être répercutée dans `landing.blade.php` (Concept, Tarifs, FAQ) et `legal.blade.php` (CGU).

| ID | Règle affichée | Section |
|---|---|---|
| RL-01 | Le code de recherche est remis par une pharmacie partenaire, au comptoir ou par notification. | Concept |
| RL-02 | Code **valable 24 h**, **usage unique**. | Accroche, Concept, FAQ, CGU §2 |
| RL-03 | Recherche dans les officines à proximité ; achat dans la plus proche qui a le produit. | Concept |
| RL-04 | Recherche 100 F, recréditée sans réponse ; incluse avec abonnement. | Tarifs, CGU §3 |
| RL-05 | Frais fixe de service de réservation 100 F, non remboursable, pas un acompte. | Tarifs, FAQ, CGU §3 |
| RL-06 | Répartition des frais de réservation : 30 % officine, 70 % RapidPharma. | Pharmacies |
| RL-07 | Abonnements 500 F / mois, 1 250 F / trimestre, 4 000 F / an. | Tarifs |
| RL-08 | Paiement mobile money ou porte-monnaie RapidPharma. | Tarifs |
| RL-09 | Dépôt gratuit des périmés dans une box, après scan de son QR code. | Box, CGU §7 |
| RL-10 | Comptes mobile et web d'une officine synchronisés. | Pharmacies |

## Règles du site

| ID | Règle |
|---|---|
| RS-01 | Aucune mesure d'audience avant consentement ; choix gardé 6 mois, modifiable via « Cookies ». |
| RS-02 | Contact : nom ≥ 2 car., téléphone ou e-mail valide, message 10 à 3 000 car., consentement obligatoire. |
| RS-03 | Anti-spam : pot de miel, délai 3 s à 2 h, 5 envois/min/IP, Turnstile facultatif. Hors délai ou en cas de panne d'envoi, le visiteur est averti et sa saisie conservée. |
| RS-04 | « Inscrire mon officine » ouvre le formulaire avec le profil « Pharmacie ». |
| RS-05 | Un seul appel à l'action principal : « Télécharger ». |
| RS-06 | HTTPS obligatoire en production ; préproduction non indexée. |
