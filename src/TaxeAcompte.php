<?php
declare(strict_types=1);

namespace Bungalows;

/** Calcule la taxe de séjour et l'acompte demandé (R11 et R12). */
final class TaxeAcompte
{
    /**
     * @return array{taxe: int, total: int, acompte: int}
     */
    public static function calculer(
        int $nombreNuits,
        int $adultes,
        int $net,
        string $arrivee,
        string $aujourdhui
    ): array {
        $nuitsTaxees = min($nombreNuits, 7);
        $taxe = 2_000 * $adultes * $nuitsTaxees;
        $total = $net + $taxe;

        if (Dates::ecartJours($aujourdhui, $arrivee) < 7) {
            $acompte = $net;
        } else {
            // 30 % du net, arrondi au millier supérieur sans nombre décimal.
            $acompte = intdiv($net * 30 + 99_999, 100_000) * 1_000;
            $acompte = min($acompte, $net);
        }

        return [
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }
}
