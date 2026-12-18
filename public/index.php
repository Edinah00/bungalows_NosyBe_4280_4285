<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Disponibilite;
use Bungalows\Tarif;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

/**
 * Liste des nuits d'un séjour (dates AAAA-MM-JJ valides) : le jour du départ n'est pas une nuit.
 * Si Dates.php fournit déjà cette liste, remplacer le corps par un appel à cette fonction.
 */
function nuitsDuSejour(string $arrivee, string $depart): array
{
    $nuits = [];
    for ($j = new DateTimeImmutable($arrivee); $j < new DateTimeImmutable($depart); $j = $j->modify('+1 day')) {
        $nuits[] = $j->format('Y-m-d');
    }
    return $nuits;
}

Flight::route('GET /', fn () => page());

// Niveau 1 : contrôle de la demande (R1, R3, R4). Niveau 2 : séjour minimal (R7), puis devis.
Flight::route('POST /devis', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $capacite = Bungalow::capacite($db, $saisie['id_bungalow']);
    $erreurs = Validation::controler(
        $saisie['arrivee'],
        $saisie['depart'],
        $saisie['adultes'],
        $saisie['enfants'],
        $capacite,
        $jour
    );

    // Séjour minimal (R7) et disponibilité (R2) : seulement si la demande est valide.
    // Les deux refus peuvent s'afficher ensemble (§ 2.4).
    if ($erreurs === []) {
        $nuits = nuitsDuSejour($saisie['arrivee'], $saisie['depart']);
        $minimum = Tarif::sejourMinimal($nuits);
        if (count($nuits) < $minimum) {
            $erreurs[] = "Séjour minimal : $minimum nuits pour ces dates.";
        }

        if (!Disponibilite::estDisponible(
            $db,
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs[] = 'Bungalow occupé ou fermé sur ces dates.';
        }
    }

    if ($erreurs === []) {
        // Le devis (R5, R6, R8 à R12) sera ajouté ici par Edinah.
        page(['saisie' => $saisie, 'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.']]);
        return;
    }

    page(['saisie' => $saisie, 'resultat' => ['erreurs' => $erreurs]]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();