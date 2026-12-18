# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** RAKOTOMALALA Andriatsiory Alexandre
**Numéro étudiant :** ETU4339
**Binôme avec :** MIALISOA Tsiky Christelle (ETU4225)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | à compléter | Claude Code, Claude Opus 5.5 | Compléter mon fichier de routes `app/config/routes.php` | Rejetée | L'IA avait créé des routes dans `app/config/`, des contrôleurs et une classe de validation R1 dans `src/`. Après relecture de la consigne (routes dans `public/index.php`), je lui ai fait déplacer les routes, puis j'ai tout retiré pour repartir étape par étape | Essais curl de R1 (30 février, `2027-2-5`, départ = arrivée, arrivée passée) faits par l'IA ; code finalement non conservé | — |
| 2 | à compléter | Claude Code, Claude Opus 5.5 | Expliquer comment faire R1 et le fonctionnement global du projet (requête, niveaux, cycle Git) | Gardée (explication, pas de code) | Aucune | Relecture avec `tp-etudiant.md` (§1.1, §1.4, §2.4) | — |
| 3 | à compléter | Claude Code, Claude Opus 5.5 | Corriger ma route `POST /devis` qui ne faisait que réafficher la page | Gardée | Aucune pour l'instant | Essai curl : champs réaffichés, résultat « Demande du 2026-12-18 : acceptable » | à compléter |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
