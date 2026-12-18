<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Remise;
use Bungalows\TaxeAcompte;
use Bungalows\Tarif;
use Bungalows\Validation;
use Bungalows\Annulation;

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
        $nuits = Dates::nuits($saisie['arrivee'], $saisie['depart']);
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
        $bungalow = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $bungalow->execute(['id' => $saisie['id_bungalow']]);
        $prixBase = (int) $bungalow->fetchColumn();

        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            $prix = Tarif::prixNuit($prixBase, $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            $hauteSaison = $hauteSaison || Tarif::estHauteSaison($nuit);
        }

        $remise = Remise::calculer(
            $db,
            $saisie['email'],
            $jour,
            count($nuits),
            $sousTotal,
            $hauteSaison
        );
        $net = $sousTotal - $remise['montant'];
        $frais = TaxeAcompte::calculer(
            count($nuits),
            $saisie['adultes'],
            $net,
            $saisie['arrivee'],
            $jour
        );

        $libelleRemise = $remise['type'] === 'aucune'
            ? 'Remise (aucune, 0 %)'
            : sprintf('Remise (%s, %d %%)', $remise['type'], $remise['pourcentage']);
        $lignes = [
            ['Nombre de nuits', (string) count($nuits)],
            ['Sous-total', $sousTotal],
            [$libelleRemise, -$remise['montant']],
            ['Net après remise', $net],
            ['Taxe de séjour (à payer sur place)', $frais['taxe']],
            ['Total', $frais['total']],
            ['Acompte (à payer en ligne)', $frais['acompte']],
        ];

        page([
            'saisie' => $saisie,
            'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
            'resultat' => [
                'lignes' => $lignes,
                'detail' => $detail,
            ],
        ]);
        return;
    }

    page(['saisie' => $saisie, 'resultat' => ['erreurs' => $erreurs]]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
// Niveau 3 : annulation (R13, R14). La « date du jour » du formulaire est la date d'annulation.
Flight::route('POST /annuler/@id', function ($id) {
    $res = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());

    if ($res['erreurs'] !== []) {
        page(['message' => ['type' => 'erreur', 'texte' => implode(' ', $res['erreurs'])]]);
        return;
    }

    $texte = sprintf(
        'Réservation %d annulée (%d jours avant l\'arrivée, pénalité %d %%). Pénalité : %s Ar, remboursement : %s Ar, reste dû : %s Ar.',
        (int) $id,
        $res['jours_avant'],
        $res['pourcentage'],
        number_format($res['penalite'], 0, ',', ' '),
        number_format($res['remboursement'], 0, ',', ' '),
        number_format($res['reste_du'], 0, ',', ' ')
    );
    page(['message' => ['type' => 'ok', 'texte' => $texte]]);
});
//   POST /annuler/@id    annule une réservation

Flight::start();
