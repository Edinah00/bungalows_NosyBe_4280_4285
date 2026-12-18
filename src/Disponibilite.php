<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    // nombre de conflits (réservations + fermetures)
    public static function compterConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        int $ignorer = 0
    ): int {
        $sql = "SELECT
                  (SELECT COUNT(*) FROM reservation
                    WHERE id_bungalow = :id AND statut = 'CONFIRMEE'
                      AND arrivee < :depart AND depart > :arrivee
                      AND id <> :ignorer)
                + (SELECT COUNT(*) FROM fermeture
                    WHERE id_bungalow = :id
                      AND debut < :depart AND fin > :arrivee)";

        $req = $db->prepare($sql);
        $req->execute([
            'id' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'ignorer' => $ignorer,
        ]);

        return (int) $req->fetchColumn();
    }

    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        int $ignorer = 0
    ): bool {
        return self::compterConflits($db, $idBungalow, $arrivee, $depart, $ignorer) === 0;
    }
}