<?php 
declare(strict_types=1);
namespace Bungalows;
use PDO;
use Bungalows\Base;
use Bungalows\Verification;
final class Payement{
    public static function checkIfEcartDeJourInferieur7($reservationId){
        $reservation = Verification::getById($reservationId);
        $ecartJour = Dates::ecartJours($reservation['cree_le'], $reservation['arrivee']);
        if($ecartJour <= 7){
            return true;
        }
        return false;
    }
    public static function versement($reservationId){
        $reservation = Verification::getById($reservationId);
        $inf7 = self::checkIfEcartDeJourInferieur7($reservationId);
        $versement= $reservation['verse'];
        if($inf7){
            $versement = $reservation['net'];
        }
        else{
            $versement = $reservation['net'] * 0.3;
        }
        $stmt = Base::ouvrir()->prepare(
            "UPDATE reservation SET verse = :versement WHERE id = :reservationId"
        );
        $stmt->execute(['versement' => $versement, 'reservationId' => $reservationId]);
    }
    
}


?>