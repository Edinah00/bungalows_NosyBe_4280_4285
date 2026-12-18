<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Lecture des bungalows en base. */
final class Bungalow
{
    /** Capacité du bungalow, ou null si ce numéro n'existe pas. */
    public static function capacite(PDO $db, int $id): ?int
    {
        $req = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $req->execute([':id' => $id]);
        $capacite = $req->fetchColumn();

        return $capacite === false ? null : (int) $capacite;
    }
}