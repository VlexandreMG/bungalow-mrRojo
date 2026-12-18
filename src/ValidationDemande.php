<?php
namespace Bungalows;

use DateTimeImmutable;
use Bungalows\Bungalow;

class ValidationDemande {
    /**
     * R1 : contrôle des dates de la demande.
     * $arrivee et $depart viennent de Dates::lire() : null si ce n'est pas une vraie date AAAA-MM-JJ.
     * Retourne la liste des refus (tableau vide si tout va bien).
     */
    public function checkDate(?DateTimeImmutable $arrivee, ?DateTimeImmutable $depart, DateTimeImmutable $jour): array {
        $erreurs = [];

        // si une date n'existe pas (ex. 30 février) ou n'est pas au format AAAA-MM-JJ
        if ($arrivee === null) {
            $erreurs[] = "Date d'arrivée invalide (format AAAA-MM-JJ, date réelle).";
        }
        if ($depart === null) {
            $erreurs[] = "Date de départ invalide (format AAAA-MM-JJ, date réelle).";
        }
        // date invalide : seul ce refus s'affiche (énoncé §2.4)
        if ($erreurs !== []) {
            return $erreurs;
        }

        // si l'arrivée est dans le passé (arriver le jour même est permis)
        if ($arrivee < $jour) {
            $erreurs[] = "L'arrivée (" . $arrivee->format('Y-m-d') . ") est dans le passé.";
        }

        // si le départ n'est pas strictement après l'arrivée
        if ($depart >= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }

        return $erreurs;
    }

    public function checkThirtyNight($arrivee, $depart) {
        // Scinde pour avoir le premier nombre de la date 
        // Scinder($arrivee,2)

        // Une condition si la soustraction de $arrivee et $depart 
        // est inferieur à 30 
        // si oui , donne une erreur , si non , on passe 
    }

    public function checkCapacite($enfant , $adulte, $bungalow): array {
        $erreurs = [];    

        if ($bungalow === null) {
            $erreurs[] = "Ce bungalow n'existe pas.";
        }

        if ($adulte < 1) {
            $erreurs[] = "Ils faut au moins un adulte.";
        }

        $new_enfant = intdiv($enfant + 1, 2);

        if (($adulte + $new_enfant) > $bungalow['capacite']) {
            $erreurs[] = "Il n'y a pas assez de place.";
        }
        
        return $erreurs;
    }
}

?>
