<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Tarification des nuits : saison (R5) et week-end (R6).
 * Une nuit est une date texte AAAA-MM-JJ (la date du soir).
 * Tous les montants sont des entiers, en ariary.
 */
final class Tarif
{
    /** Coefficient de saison en pourcentage : 100 (basse), 120 (moyenne) ou 150 (haute). */
    public static function coefSaison(string $nuit): int
    {
        // On ne garde que "MM-JJ" : la saison ne dépend pas de l'année.
        // Les comparaisons de textes fonctionnent avec ce format, bornes incluses.
        $md = substr($nuit, 5);

        // Haute : 15 juillet au 15 septembre, et 15 décembre au 5 janvier.
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }

        // Moyenne : 1er mai au 14 juillet, et 16 septembre au 30 novembre.
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }

        // Basse : le reste.
        return 100;
    }

    /** Vrai si la nuit est de haute saison. */
    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefSaison($nuit) === 150;
    }

    /** Prix d'une nuit : base × saison % × week-end % / 10 000, arrondi à l'ariary le plus proche. */
    public static function prixNuit(int $base, string $nuit): int
    {
        // Les nuits du vendredi (5) et du samedi (6) sont majorées de 20 %.
        $jourSemaine = (int) (new \DateTimeImmutable($nuit))->format('N');
        $coefWeekEnd = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;

        // Arrondi (0,5 vers le haut) en entiers : on ajoute la moitié du diviseur.
        return intdiv($base * self::coefSaison($nuit) * $coefWeekEnd + 5000, 10000);
    }

    /**
     * Séjour minimal exigé (R7), d'après la liste des nuits du séjour :
     * 5 nuits si une nuit tombe entre le 24 décembre et le 1er janvier (inclus),
     * sinon 3 nuits si une nuit est de haute saison, sinon 1 nuit.
     * L'exigence la plus forte s'applique.
     */
    public static function sejourMinimal(array $nuits): int
    {
        $minimum = 1;

        // "Au moins une nuit" : on regarde TOUTES les nuits.
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);

            // 24 décembre au 1er janvier, bornes incluses : c'est la plus forte, on s'arrête.
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }

            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }

        return $minimum;
    }
}