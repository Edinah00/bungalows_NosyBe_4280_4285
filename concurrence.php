<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;
function ouvrirBaseTemporaire(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');
    return $db;
}

function preparerBaseTemporaire(string $fichier): PDO
{
    $db = ouvrirBaseTemporaire($fichier);
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }
    $db->exec($schema);
    $db->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 4, 100000)");
    return $db;
}

function insererReservationDirectement(PDO $db, string $nom): void
{
    $requete = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES (1, :nom, :email, '2027-04-10', '2027-04-12', 2, 0,
                 'CONFIRMEE', 200000, 8000, 60000, '2026-12-18')"
    );
    $requete->execute(['nom' => $nom, 'email' => strtolower(str_replace(' ', '', $nom)) . '@test.mg']);
}

$fichierSansVerrou = tempnam(sys_get_temp_dir(), 'bungalows-sans-verrou-');
$fichierAvecVerrou = tempnam(sys_get_temp_dir(), 'bungalows-avec-verrou-');

try {
    // Scénario A : les deux connexions vérifient avant qu'aucune n'insère.
    $a1 = preparerBaseTemporaire($fichierSansVerrou);
    $a2 = ouvrirBaseTemporaire($fichierSansVerrou);
    $libre1 = Disponibilite::estDisponible($a1, 1, '2027-04-10', '2027-04-12');
    $libre2 = Disponibilite::estDisponible($a2, 1, '2027-04-10', '2027-04-12');

    if (!$libre1 || !$libre2) {
        throw new RuntimeException('Le scénario sans verrou devait commencer avec deux vérifications libres.');
    }

    insererReservationDirectement($a1, 'Client A');
    insererReservationDirectement($a2, 'Client B');
    $nombreSansVerrou = (int) $a1->query('SELECT COUNT(*) FROM reservation')->fetchColumn();
    echo "Sans verrou : les deux connexions ont vu le séjour libre et ont inséré. Réservations : $nombreSansVerrou.\n";

    // Scénario B : la première connexion verrouille avant de vérifier et d'insérer.
    $b1 = preparerBaseTemporaire($fichierAvecVerrou);
    $b2 = ouvrirBaseTemporaire($fichierAvecVerrou);
    $b1->exec('BEGIN IMMEDIATE');

    if (!Disponibilite::estDisponible($b1, 1, '2027-04-10', '2027-04-12')) {
        throw new RuntimeException('Le scénario verrouillé devait commencer avec un séjour libre.');
    }

    try {
        $b2->exec('BEGIN IMMEDIATE');
        $b2->exec('ROLLBACK');
        throw new RuntimeException('La seconde connexion a obtenu le verrou alors que le premier le détenait.');
    } catch (PDOException $erreur) {
        echo "Avec BEGIN IMMEDIATE : la seconde connexion ne peut pas entrer pendant que la première détient le verrou.\n";
    }

    insererReservationDirectement($b1, 'Premier client');
    $b1->exec('COMMIT');

    try {
        Reservation::enregistrer(
            $b2,
            [
                'id_bungalow' => 1,
                'nom_client' => 'Second client',
                'email' => 'second@test.mg',
                'arrivee' => '2027-04-10',
                'depart' => '2027-04-12',
                'adultes' => 2,
                'enfants' => 0,
            ],
            200000,
            8000,
            60000,
            '2026-12-18'
        );
        throw new RuntimeException('La seconde réservation aurait dû être refusée.');
    } catch (RuntimeException $erreur) {
        if ($erreur->getMessage() !== 'Bungalow occupé ou fermé sur ces dates.') {
            throw $erreur;
        }
        echo "Après le COMMIT du premier client : Reservation refuse la seconde demande, le séjour est occupé.\n";
    }
} finally {
    unset($a1, $a2, $b1, $b2);
    foreach ([$fichierSansVerrou, $fichierAvecVerrou] as $fichier) {
        foreach ([$fichier, $fichier . '-journal', $fichier . '-wal', $fichier . '-shm'] as $chemin) {
            if (is_file($chemin)) {
                unlink($chemin);
            }
        }
    }
}
