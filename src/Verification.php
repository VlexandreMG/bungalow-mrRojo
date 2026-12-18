<?php 
declare(strict_types=1);
namespace Bungalows;
use PDO;
use Dates;
final class Verification{
    public function __construct(private PDO $db){}
    public function getById($reservationId){
        $sql = "SELECT * FROM reservation WHERE id=:reservationId";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':reservationId', $reservationId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getReservationChevaucher($reservationId){
        $reservationNouveaux = $this->getById($reservationId)[0];
        $dateDebut = \Bungalows\Dates::lire($reservationNouveaux['depart']);
        $datesFin = \Bungalows\Dates::lire($reservationNouveaux['fin']);

        $sql = "SELECT COUNT(*) FROM reservation
        WHERE (depart<=:dateDebut AND fin>=:datefin) OR (depart>=:dateDebut AND fin<=:dateFin) AND statut='CONFIRMEE'";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':dateDebut', $dateDebut);
        $stmt->bindParam(':dateFin', $datesFin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
    public function annulerStatutReservation($reservationId){
    
        $reservation = $this->getById($reservationId)[0];
        $chevauchement = $this->getReservationChevaucher($reservationId)[0];
        if($chevauchement>0){
            $sql = "UPDATE reservation SET statut='ANNULEE' WHERE id=:reservationId";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':reservationId', $reservationId);
            $stmt->execute();
            return "La reservation est annule";
        }
    
    }
}

?>