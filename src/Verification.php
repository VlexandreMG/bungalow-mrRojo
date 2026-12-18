<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Bungalows\Base;
use Bungalows\Remise;
use Bungalows\Dates;
use Bungalows\Payement;
final class Verification
{
    public static function getById(int $reservationId): ?array
    {
        $stmt = Base::ouvrir()->prepare(
            'SELECT * FROM reservation WHERE id = :reservationId'
        );
        $stmt->execute(['reservationId' => $reservationId]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reservation === false ? null : $reservation;
    }

    public static function getAllReservations(): array
    {
        $sql = 'SELECT r.*, b.nom AS bungalow
                FROM reservation r
                JOIN bungalow b ON r.id_bungalow = b.id
                ORDER BY r.arrivee, r.id';

        return Base::ouvrir()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getReservationChevaucher(int $reservationId): int
    {
        $reservation = self::getById($reservationId);
        if ($reservation === null) {
            return 0;
        }

        $sql = "SELECT COUNT(*)
                FROM reservation
                WHERE id_bungalow = :id_bungalow
                    AND id != :id
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart > :arrivee";

        $stmt = Base::ouvrir()->prepare($sql);
        $stmt->execute([
            'id_bungalow' => $reservation['id_bungalow'],
            'id' => $reservationId,
            'arrivee' => $reservation['arrivee'],
            'depart' => $reservation['depart'],
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function annulerStatutReservation(int $reservationId): void
    {
        $reservation = self::getById($reservationId);
        if ($reservation === null || $reservation['statut'] !== 'CONFIRMEE') {
            return;
        }

        if (self::getReservationChevaucher($reservationId) === 0) {
            return;
        }

        $stmt = Base::ouvrir()->prepare(
            "UPDATE reservation SET statut = 'ANNULEE' ,annulee_le = :annulee_le WHERE id = :reservationId"
        );
        $stmt->execute([
            'reservationId' => $reservationId,
            'annulee_le' => date('Y-m-d'),
        ]);
    }

    public static function annulerLesReservationEnChevauchement(): array
    {
        foreach (self::getAllReservations() as $reservation) {
            self::annulerStatutReservation((int) $reservation['id']);
            // Remise::ajouterRemise((int) $reservation['id']);
            Payement::versement((int) $reservation['id']);
        }

        return self::getAllReservations();
    }
   
}
