<?php 
declare(strict_types=1);
namespace Bungalows;
use PDO;
use Bungalows\Base;
use Bungalows\Verification;
final class Payement{
    public static function checkIfEcartDeJourInferieur7($reservationId){
        $reservation = Verification::getById($reservationId);
        $ecartJour = Dates::ecartJours($reservation['arrivee'], $reservation['depart']);
        if($ecartJour < 7){
            return true;
        }
        return false;
    }
    
}


?>