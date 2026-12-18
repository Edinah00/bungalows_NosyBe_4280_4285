<?php

namespace Bungalows;

/**
 * Contrôle d'une demande de séjour : R1, R3, R4 et bungalow inexistant.
 * Aucune lecture de la base ni de la date du jour : tout arrive en paramètres.
 */
class Validation
{
    /**
     * @param string   $arrivee    date d'arrivée saisie (AAAA-MM-JJ attendu)
     * @param string   $depart     date de départ saisie (AAAA-MM-JJ attendu)
     * @param int      $adultes    nombre d'adultes
     * @param int      $enfants    nombre d'enfants (moins de 12 ans)
     * @param int|null $capacite   capacité du bungalow, ou null s'il n'existe pas
     * @param string   $aujourdhui date du jour (AAAA-MM-JJ), simulée ou non
     * @return string[] liste des refus (vide si la demande est valide)
     */
    public static function controler(
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        ?int $capacite,
        string $aujourdhui
    ): array {
        // R1 : si une date est invalide, SEUL ce refus s'affiche.
        $erreursDates = [];
        if (!self::dateValide($arrivee)) {
            $erreursDates[] = "La date d'arrivée n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if (!self::dateValide($depart)) {
            $erreursDates[] = "La date de départ n'est pas une date valide (format AAAA-MM-JJ).";
        }
        if ($erreursDates !== []) {
            return $erreursDates;
        }

        $erreurs = [];

        // R1 : arrivée pas dans le passé (le jour même est permis).
        // Les dates sont au format AAAA-MM-JJ : la comparaison de textes fonctionne.
        if ($arrivee < $aujourdhui) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }

        // R1 : départ strictement après l'arrivée.
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        } else {
            // R4 : 30 nuits au plus (le jour du départ n'est pas une nuit).
            if (self::nombreNuits($arrivee, $depart) > 30) {
                $erreurs[] = "Un séjour dure 30 nuits au plus.";
            }
        }

        // R4 : au moins un adulte.
        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        // Bungalow inexistant, sinon R3 : capacité.
        if ($capacite === null) {
            $erreurs[] = "Ce bungalow n'existe pas.";
        } else {
            // Deux enfants occupent une place : arrondi au supérieur, en entiers.
            $places = $adultes + intdiv(max(0, $enfants) + 1, 2);
            if ($places > $capacite) {
                $erreurs[] = "Capacité dépassée : $places places nécessaires pour $capacite.";
            }
        }

        return $erreurs;
    }

    /** Vraie date au format strict AAAA-MM-JJ (le 30 février est refusé). */
    private static function dateValide(string $texte): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $texte, $m)) {
            return false;
        }
        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }

    /** Nombre de nuits entre deux dates valides (arrivée incluse, départ exclu). */
    private static function nombreNuits(string $arrivee, string $depart): int
    {
        $a = new \DateTimeImmutable($arrivee);
        $d = new \DateTimeImmutable($depart);
        return (int) $a->diff($d)->days;
    }
}