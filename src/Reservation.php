<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

final class Reservation
{
    public static function enregistrer(
        PDO $db,
        array $demande,
        int $net,
        int $taxe,
        int $acompte,
        string $dateCreation
    ): int {
        // Verrouille la base en écriture avant le contrôle de disponibilité.
        $db->exec('BEGIN IMMEDIATE');
        $transactionTerminee = false;

        try {
            // Le contrôle et l'insertion restent dans la même transaction.
            $disponible = Disponibilite::estDisponible(
                $db,
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            );

            if (!$disponible) {
                // L'exception déclenche le rollback dans le bloc finally.
                throw new RuntimeException('Bungalow occupé ou fermé sur ces dates.');
            }

            // Enregistre les données du séjour, du devis et l'acompte versé.
            $requete = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart,
                     adultes, enfants, statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id, :nom, :email, :arrivee, :depart,
                     :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :acompte, :date)"
            );

            $requete->execute([
                'id' => $demande['id_bungalow'],
                'nom' => $demande['nom_client'],
                'email' => $demande['email'],
                'arrivee' => $demande['arrivee'],
                'depart' => $demande['depart'],
                'adultes' => $demande['adultes'],
                'enfants' => $demande['enfants'],
                'net' => $net,
                'taxe' => $taxe,
                'acompte' => $acompte,
                'date' => $dateCreation,
            ]);

            // Mémorise l'identifiant créé, puis valide la transaction.
            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionTerminee = true;

            return $id;
        } finally {
            // Si le contrôle, l'insertion ou le COMMIT échoue, annule la transaction.
            if (!$transactionTerminee) {
                try {
                    $db->exec('ROLLBACK');
                } catch (Throwable) {
                    // Préserve l'erreur initiale si SQLite a déjà annulé la transaction.
                }
            }
        }
    }
}
