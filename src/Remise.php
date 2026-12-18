<?php 
declare(strict_types=1);
namespace Bungalows;
use PDO;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Verification;
final class Remise{
    public static function getRemise(int $reservation){
        $remise = 0;
        $verification = Verification::getById($reservation);
        $ecartJour = Dates::ecartJours($verification['arrivee'], $verification['depart']);
        $nbNuit = $ecartJour;
        if($nbNuit >= 7){
            $remise = 10;
        }
        if($nbNuit>=14){
            $remise = 15;
        }
        return $remise;
    }
    public static function ajouterRemise(int $reservationId){
        $reservation = Verification::getById($reservationId);
        $valeurNet = $reservation['net'];
        $remise = self::getRemise($reservationId);
        if($remise > 0){
            $valeurNet = $valeurNet - ($valeurNet * $remise / 100);
            $stmt = Base::ouvrir()->prepare(
                "UPDATE reservation SET net = :valeurNet WHERE id = :reservationId"
            );
            $stmt->execute(['valeurNet' => $valeurNet, 'reservationId' => $reservationId]);
        }

    }

}

?>