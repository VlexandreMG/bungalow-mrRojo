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
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }

        return $erreurs;
    }

    /**
     * R4 : un séjour dure 30 nuits au plus.
     * $arrivee et $depart sont des dates valides (checkDate() est passé avant).
     */
    public function checkThirtyNight(DateTimeImmutable $arrivee, DateTimeImmutable $depart): array {
        $erreurs = [];

        // Nombre de nuits = nombre de jours entre l'arrivée et le départ
        // (diff() compte les jours réels, même si le séjour change de mois ou d'année)
        $nuits = $arrivee->diff($depart)->days;

        // Une condition si le nombre de nuits est supérieur à 30
        // si oui, donne une erreur, si non, on passe
        if ($nuits > 30) {
            $erreurs[] = "Un séjour dure 30 nuits au plus (ici $nuits nuits).";
        }

        return $erreurs;
    }

    public function checkCapacite($enfant , $adulte, $bungalow): array {
        $erreurs = [];    

        if ($bungalow === null) {
            $erreurs[] = "Ce bungalow n'existe pas.";
            return $erreurs;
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
