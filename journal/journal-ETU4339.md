**Journal de bord individuel (exemple rempli)**  

    **Nom et prénom :** RAKOTOMALALA Andriatsiory Alexandre  
      
     **Numéro étudiant :** ETU4339  

     **Binôme avec :** MIALISOA Tsiky Christelle (ETU4225)  
 
    **Journal**  
  
|  |  |  |  |  |  |  |  
| - | - | - | - | - | - | - |  
|   |    |    |    |    |    |    |  
|   |    |    |    |    |    |    |  
|   |    |    |    |    |    |    |  
|   |    |    |    |    |    |    |  
| **N°** |  **Date et heure** |  **Niveau** |  **Tâche réalisée** |  **Hash du commit** |  **Jeu d'essai vérifié** |  **Remarque** |  
| 1 |  18/12 11h24 |  1 |  Ajout des fichiers journaux(R1) |  05f170a |  Pas de jeu d’essaie |  Pas de remarque |  
| 2 |  18/12 11h26 |  1 |  Régler les informations personnelles du journal (R1) |  daf95fc |  Pas de jeu d’essaie |  Pas de remarque |  
| 3 |  18/12 13h02 |  1 |  Ajout de la route pour /devis (R1) |  005212c |  Pas de jeu d’essaie |  La route est infamilier. |  
| 4 |  18/12 13h21 |  1 |  Instancier validationDemande |  `f41cf47` |  Pas de jeu d’essaie |  Les syntaxes sont pas difficiles en faite |  
| 5 |  18/12 12h50 |  1 |  Convertir arrivee et depart en format `AAAA-MM-JJ` |  `74606de` |  Test avec var_dump |  Pas de remarque |  
| 6 |  18/12 13h49 |  1 |  Achèvement de R1 : fonction `checkDate()` (dates réelles, arrivée pas dans le passé, départ après l'arrivée) |  `a82b973` |  Date du jour 2026-12-18 : 30 février 2027, `2027-2-5`, 10 → 10 février 2027, 10 → 12 décembre 2026 refusés ; 18 → 20 décembre 2026 et 10 → 13 février 2027 acceptés |  Une date invalide affiche seule son refus |  
| 7 |  18/12 14h47 |  1 |  Ajout de `getBungalowById()` dans `src/Bungalow.php` : récupérer le bungalow par son id (requête préparée, paramètre lié) |  `a19b2ac` |  id 2 → Vanille (capacité 4, 180 000 Ar) ; id 99 → `null` |  Servira pour la capacité (R3) et le refus d'un bungalow inexistant |  
| 8 |  18/12 15h26 |  1 |  Contrôle de capacité `checkCapacite()` (R3) : `adultes + intdiv(enfants + 1, 2)` ≤ capacité ; correction de l'erreur 500 (`use Bungalows\Bungalow;` manquant) |  `caa4ec9` |  Date du jour 2026-12-18, 10 → 13 février 2027 : Ylang 2 + 1 refusé, Vanille 2 + 4 accepté, Vanille 2 + 5 refusé, Vanille 0 + 1 refusé |  Encore quelque erreurs à corriger |  
| 9 |  18/12 15h43 |  1 |  Correction de `checkCapacite()` : `$adulte < 1` au lieu de `$enfant == 0 \|\| $adulte == 0` (0 enfant est permis, R4), messages de refus plus clairs |  `17e10e7` |  Date du jour 2026-12-18, Vanille 10 → 13 février 2027 : 2 + 0 accepté, 2 + 4 accepté, 0 + 1 refusé (au moins un adulte) ; Ylang 2 + 1 refusé (pas assez de place) |  Reste plus qu’à afficher les erreurs de L1 |  
| 10 |  18/12 15h51 |  1 |  Déboguer la route `/devis` : afficher à la fois les refus de R1 (`checkDate()`) et de R3 (`checkCapacite()`) |  `8b623b9` |  Toute demande donnait une erreur 500 |  `$erreur[] = ...` mettait les tableaux de refus l'un dans l'autre : la vue recevait des tableaux au lieu de textes |  
| 11 |  18/12 16h08 |  1 |  Achèvement de R3 : fusion des refus avec `array_merge` (R3 contrôlé seulement si les dates sont valides, §2.4), refus d'un bungalow inexistant |  `7aeec78` |  Date du jour 2026-12-18 : 30 février 2027 refusé (date invalide), 10 → 10 février 2027 refusé ; plus d'erreur 500. Mais Vanille 10 → 13 février 2027, 2 + 0 est refusé à tort |  À corriger : `$depart >= $arrivee` au lieu de `$depart <= $arrivee` dans `checkDate()` refuse toutes les demandes valides ; un bungalow inexistant lit encore `$bungalow['capacite']` |  
| 12 |  18/12 16h20 |  1 |  Début de R4 : squelette de `checkThirtyNight()` avec ma to-do en commentaires |  `fb9759b` |  Pas de jeu d'essai (fonction vide) |  Mon idée de départ (scinder la date pour prendre le jour) ne marchait pas si le séjour change de mois |  
| 13 |  18/12 16h27 |  1 |  Achèvement de `checkThirtyNight()` (R4, 30 nuits au plus) : nombre de nuits avec `$arrivee->diff($depart)->days` |  `78d0be9` |  Pas de jeu d'essai sur la page (fonction pas encore appelée dans la route) |  La condition a été commitée avec `$nuits < 30` au lieu de `$nuits > 30` |  
| 14 |  18/12 16h30 |  1 |  Régler quelques erreurs : `checkThirtyNight()` appelée dans la route avec `array_merge` ; `$depart <= $arrivee` rétabli dans `checkDate()` |  `fcb8551` |  Date du jour 2026-12-18, Vanille 2 + 0 : 10 → 10 février 2027 refusé, 10 → 12 décembre 2026 refusé (R1 corrigé) ; mais 10 → 13 février 2027 refusé (« 3 nuits ») et 10 février → 13 mars 2027 accepté |  À corriger : R4 inversé, remettre `$nuits > 30` ; `return` manquant après « Ce bungalow n'existe pas » |  
  
   
    **Relectures croisées**  
  
|  |  |  |  |  
| - | - | - | - |  
|   |    |    |    |  
|   |    |    |    |  
|   |    |    |    |  
|   |    |    |    |  
| **Niveau** |  **Hash relu** |  **Remarque faite à l'autre** |  **Suite donnée (hash)** |  
| 1 |  `b73c0d8` |  La requête compte deux fois les fermetures qui touchent une réservation |  `7d8e3f4` |  
| 2 |  `3b5a8f1` |  Le pourcentage de fidélité est écrit en dur à deux endroits |  `f6e07c3` |  
     
    **Étiquettes de fin de niveau posées par moi**  
  
|  |  |  |  
| - | - | - |  
|   |    |    |  
|   |    |    |  
|   |    |    |  
|   |    |    |  
| **Niveau** |  **Étiquette Git** |  **Hash** |  
| 1 |  `niveau-1` |  `2a6b9c0` |  
| 2 |    |    |  
| 3 |    |    |  
     
