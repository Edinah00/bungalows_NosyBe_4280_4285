<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Annulation d'une réservation (R13, R14). */
final class Annulation
{
    // Seuils en jours, du plus grand au plus petit. Pourcentages : un de plus que de seuils.
    private const SEUILS_NORMAL = [14, 7, 2];
    private const SEUILS_HAUTE = [28, 14, 4];
    private const POURCENTAGES = [0, 30, 70, 100];

    /** Pourcentage de pénalité selon les jours avant l'arrivée et la saison d'arrivée. */
    public static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        $seuils = $hauteSaison ? self::SEUILS_HAUTE : self::SEUILS_NORMAL;
        foreach ($seuils as $i => $seuil) {
            if ($joursAvant >= $seuil) {
                return self::POURCENTAGES[$i];
            }
        }
        return self::POURCENTAGES[3]; // 100 %
    }

    /** Montants en entiers : pénalité, remboursement, reste dû. */
    public static function montants(int $net, int $verse, int $pourcentage): array
    {
        $penalite = intdiv($net * $pourcentage + 50, 100);
        return [
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    /**
     * Annule la réservation $id à la date $jour.
     * Retourne ['erreurs' => [...]] en cas de refus, sinon
     * ['erreurs' => [], 'jours_avant', 'pourcentage', 'penalite', 'remboursement', 'reste_du'].
     */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $req = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $req->execute(['id' => $id]);
        $r = $req->fetch();

        if ($r === false) {
            return ['erreurs' => ['Réservation introuvable.']];
        }
        if ($r['statut'] === 'ANNULEE') {
            return ['erreurs' => ['Réservation déjà annulée.']];
        }
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ["Date d'annulation invalide."]];
        }
        if ($jour >= $r['depart']) {
            return ['erreurs' => ['Séjour terminé : annulation impossible.']];
        }

        $joursAvant = Dates::ecartJours($jour, $r['arrivee']);
        $pourcentage = self::pourcentage($joursAvant, Tarif::estHauteSaison($r['arrivee']));
        $m = self::montants((int) $r['net'], (int) $r['verse'], $pourcentage);

        $maj = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :jour
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $maj->execute([
            'penalite' => $m['penalite'],
            'remboursement' => $m['remboursement'],
            'jour' => $jour,
            'id' => $id,
        ]);
        if ($maj->rowCount() === 0) {
            return ['erreurs' => ['Réservation déjà annulée.']];
        }

        return ['erreurs' => [], 'jours_avant' => $joursAvant, 'pourcentage' => $pourcentage] + $m;
    }
}