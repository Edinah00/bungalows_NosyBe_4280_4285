<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calcule la remise applicable selon la durée et la fidélité du client. */
final class Remise
{
    /**
     * Calcule la remise unique la plus avantageuse (R8 à R10).
     *
     * @return array{type: string, pourcentage: int, montant: int, sejours_termines: int}
     */
    public static function calculer(
        PDO $db,
        string $email,
        string $aujourdhui,
        int $nombreNuits,
        int $sousTotal,
        bool $hauteSaison
    ): array {
        $emailNormalise = strtoupper(trim($email));
        $requete = $db->prepare(
            "SELECT COUNT(*)
               FROM reservation
              WHERE UPPER(TRIM(email)) = :email
                AND statut = 'CONFIRMEE'
                AND depart <= :aujourdhui"
        );
        $requete->execute([
            'email' => $emailNormalise,
            'aujourdhui' => $aujourdhui,
        ]);
        $sejoursTermines = (int) $requete->fetchColumn();

        $pourcentageDuree = 0;
        if ($nombreNuits >= 14) {
            $pourcentageDuree = 15;
        } elseif ($nombreNuits >= 7) {
            $pourcentageDuree = 10;
        }

        $pourcentageFidelite = 0;
        if (!$hauteSaison) {
            if ($sejoursTermines >= 5) {
                $pourcentageFidelite = 8;
            } elseif ($sejoursTermines >= 2) {
                $pourcentageFidelite = 5;
            }
        }

        // En cas d'égalité, la remise de durée est prioritaire (R10).
        if ($pourcentageDuree >= $pourcentageFidelite && $pourcentageDuree > 0) {
            $type = 'longue durée';
            $pourcentage = $pourcentageDuree;
        } elseif ($pourcentageFidelite > 0) {
            $type = 'fidélité';
            $pourcentage = $pourcentageFidelite;
        } else {
            $type = 'aucune';
            $pourcentage = 0;
        }

        // Arrondi à l'ariary le plus proche, avec les demis vers le haut.
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => $montant,
            'sejours_termines' => $sejoursTermines,
        ];
    }
}
