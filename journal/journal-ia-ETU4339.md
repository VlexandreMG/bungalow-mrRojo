**Journal d'usage de l'IA individuel (exemple rempli)**  
   
 **Nom et prénom :** RAKOTOMALALA Andriatsiory Alexandre  
   
    
   
  **Numéro étudiant :** ETU4339  
   
    
   
  **Binôme avec :** MIALISOA Tsiky Christelle (ETU4225)  
   
 **Journal**  
  
|  |  |  |  |  |  |  |  |  
| - | - | - | - | - | - | - | - |  
|   |    |    |    |    |    |    |    |  
| **N°** |  **Heure** |  **Outil et modèle** |  **Demande (résumé en une phrase)** |  **Réponse : gardée, modifiée ou rejetée** |  **Vos modifications** |  **Vérification faite (jeu d'essai, relecture)** |  **Hash du commit** |  
| 1 |  11h38 |  Claude Code, Claude Opus 5.5 |  Compléter mon fichier de routes `app/config/routes.php` |  Rejetée |  L'IA avait créé des routes dans `app/config/`, des contrôleurs et une classe de validation R1 dans `src/`. Après relecture de la consigne (routes dans `public/index.php`), je lui ai fait déplacer les routes, puis j'ai tout retiré pour repartir étape par étape |  Essais curl de R1 (30 février, `2027-2-5`, départ = arrivée, arrivée passée) faits par l'IA ; code finalement non conservé |  45a163c   |  
| 2 |  11h38 |  Claude Code, Claude Opus 5.5 |  Expliquer comment faire R1 et le fonctionnement global du projet (requête, niveaux, cycle Git) |  Gardée (explication, pas de code) |  Aucune |  Relecture avec `tp-etudiant.md` (§1.1, §1.4, §2.4) |  45a163c |  
| 3 |  13h02 |  Claude Code, Claude Opus 5.5 |  Corriger ma route `POST /devis` qui ne faisait que réafficher la page |  Gardée |  Aucune pour l'instant |  Essai curl : champs réaffichés, résultat « Demande du 2026-12-18 : acceptable » |  005212c |  
| 4 |  13h21 |  Claude Code, Claude Opus 5.5 |  Écrire la ligne qui instancie `ValidationDemande` et appelle `checkDate()` dans la route |  Modifiée |  J'avais écrit la classe avec `namespace src/;` : l'IA l'a corrigé en `namespace Bungalows;` (erreur de syntaxe, et Composer ne charge que `Bungalows`) et a ajouté le `use` dans `index.php` |  `php -l` sur les deux fichiers, `POST /devis` répond |  f41cf47 |  
| 5 |  13h29 |  Claude Code, Claude Opus 5.5 |  Transformer arrivée et départ au format `AAAA-MM-JJ` avant de les passer à `checkDate()` |  Modifiée |  Ma demande aurait corrigé les dates fausses (`2027-02-30` → `2027-03-02`) au lieu de les refuser : remplacée par `Dates::lire()`, qui renvoie `null` si la date est invalide |  Essais : `2027-02-10` → date, `2027-02-30`, `2027-2-5` et vide → `null` |  74606de |  
| 6 |  13h49 |  Claude Code, Claude Opus 5.5 |  Remplir la fonction `checkDate()` (R1) |  Modifiée |  Mes deux conditions remplacées : `($arrivee > $depart) && ($arrivee < $depart)` était toujours faux, et le test sur `'2026-02-30'` ne couvrait qu'un cas. Ajout d'un 3e paramètre `$jour` et retour d'un tableau de refus |  Jeux d'essai R1 avec curl (date du jour 2026-12-18) : 30 février, `2027-2-5`, 10 → 10 février, 10 → 12 décembre 2026 refusés ; 18 → 20 décembre 2026 et 10 → 13 février 2027 acceptés |  a82b973 |  
| 7 |  à compléter |  Claude Code, Claude Opus 5.5 |  Pourquoi `checkDate()` retourne un tableau, et pourquoi le type `?DateTimeImmutable` |  Gardée (explication, pas de code) |  Aucune |  Relecture de la vue `accueil.php` (`foreach` sur les erreurs) et du §2.4 de l'énoncé |  — |  
| 8 |  14h47 |  Claude Code, Claude Opus 5.5 |  Écrire `getBungalowById()` à partir de ma to-do (ouvrir la connexion, requête préparée, retour), avec mes étapes en commentaires |  Modifiée |  `WHERE id = $id_bungalow` remplacé par un paramètre lié `:id` (injection SQL, l'énoncé exige des paramètres liés) ; retour de la ligne du bungalow ou `null` au lieu du statement ; fonction placée dans une nouvelle classe `src/Bungalow.php` |  Essai en PHP : id 2 → Vanille (capacité 4, 180 000 Ar), id 99 → `null` |  a19b2ac |  
| 9 |  15h26 |  Claude Code, Claude Opus 5.5 |  Trouver mes erreurs dans `checkAvailable()` et l'origine de l'erreur 500 |  Gardée |  Ajout de `use Bungalows\Bungalow;` dans `index.php` (cause du 500 : classe `Bungalow` introuvable) ; fonction renommée `checkCapacite()` (R3, pas la disponibilité R2) |  Page à nouveau en 200 sur `POST /devis` |  caa4ec9 |  
| 10 |  15h26 |  Claude Code, Claude Opus 5.5 |  Arrondir `$enfant / 2` à l'entier supérieur |  Gardée |  Choix de `intdiv($enfant + 1, 2)` plutôt que `ceil()`, pour rester en entiers (pas de `float`) |  Tableau 0 à 5 enfants ; jeux d'essai R3 : Ylang 2 + 1 refusé, Vanille 2 + 4 accepté, Vanille 2 + 5 refusé |  caa4ec9 |  
| 11 |  15h43 |  Claude Code, Claude Opus 5.5 |  Comment marche `intdiv` exactement, et pourquoi `+ 1` |  Gardée (explication, pas de code) |  Aucune : j'ai reformulé moi-même (« le `+ 1` évite de jeter l'enfant seul ») |  Relecture du tableau 0 à 7 enfants donné par l'IA |  17e10e7 |
| 12 |  16h08 |  Claude Code, Claude Opus 5.5 |  Où est le problème dans la route `/devis` (erreur 500) |  Gardée |  Remplacement de `$erreur[] = ...` par `array_merge` (les tableaux de refus étaient imbriqués), contrôle R3 seulement si les dates sont valides, refus « Ce bungalow n'existe pas » ajouté dans `checkCapacite()` |  Essais curl : 30 février et départ = arrivée refusés, plus d'erreur 500 |  7aeec78 |  
| 13 |  16h27 |  Claude Code, Claude Opus 5.5 |  Remplir ma fonction `checkThirtyNight()` (R4) à partir de ma to-do |  Modifiée |  L'IA a remplacé « scinder la date » par `$arrivee->diff($depart)->days` (marche même si le mois ou l'année change) et inversé ma condition (`> 30` au lieu de `< 30`). En committant, la condition est repassée à `$nuits < 30` | Essais de l'IA en PHP : 31 nuits refusé, 30 nuits accepté, 25 janvier → 5 février accepté, 20 décembre 2027 → 25 janvier 2028 refusé |  78d0be9 |
| 14 |  16h30 |  Claude Code, Claude Opus 5.5 |  Appeler `checkThirtyNight()` dans la route et corriger les bugs signalés (`>=` dans `checkDate()`) |  Gardée |  Appel ajouté avec `array_merge` dans le `if ($erreurs === [])` ; `$depart >= $arrivee` remis en `$depart <= $arrivee` |  Essais curl : R1 de nouveau correct ; R4 encore inversé (10 → 13 février 2027 refusé) |  fcb8551 |
  
   
   
   
 **Bilan personnel**  
1. J’ai un meilleur contrôle de mon code lorsque je reflechis avant d’utiliser l’IA.  
 **Déclaration**  
- Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.  
- Je peux expliquer l'ensemble du code livré.  
