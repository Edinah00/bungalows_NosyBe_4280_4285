# Notes du binôme

**Binôme :** RAKOTOZAFY Bakonimpiaro et HASIKOLOINJANAHARY Edinah
**Groupe / classe :** Groupe B / INFO-P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |Mpiaro|Edinah|
| 2 |Mpiaro|Edinah|
| 3 |Mpiaro |Edinah |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 |R1|Arrivée le 30 février 2027, une date qui n'existe pas|Refus « date invalide », et seul ce refus s'affiche (§ 2.4). Le format est contrôlé par expression régulière, puis l'existence de la date par checkdate|Requête curl avec arrivee=2027-02-30 (le champ date du navigateur l'empêche)|
| 2 | R2 | Un séjour commence le jour où le précédent se termine (Ylang : 10–14 janvier puis 14–16 janvier) | Accepté : le jour du départ n'est pas une nuit commune aux deux séjours. | Vérification manuelle des bornes strictes de chevauchement ; essai dans l'application à confirmer. |
| 3 | R12 | Arrivée moins de 7 jours après la date du jour (exemple G : 26 février → 1er mars 2027) | L'acompte demandé est le net entier, soit 2 340 000 Ar dans l'exemple G. | Calcul manuel du délai : 3 jours, donc inférieur à 7 ; essai dans l'application à confirmer. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee_existante < depart_demande` et `depart_existant > arrivee_demande`. Les comparaisons sont strictes : un départ le jour d’une arrivée ne crée pas de chevauchement.
2. La disponibilité doit accepter une arrivée le jour d un départ par ce que l occupation du bingalow est compté de nuit et non de jour entier.
Un exemple de la vie réelle : le sejour d un client se met fin aujourd hui , cela veut dire qu il ne va plus occupé le bungalow cette nuit. De ce fait, c est acceptable si un nouveau client occupe la même bungalow à partir d aujourd'hui car bungalow libre le soir.
3. Dans l’exemple C, la remise fidélité est applicable mais écartée au profit de la remise plus forte, tandis que dans l’exemple E, elle est inapplicable car le séjour comprend une nuit de haute saison.
4. Dans l'exemple F, la taxe est de 28 000 Ar pour 14 nuits car selon les règle de gestion, le taxes n est appliqué que durant les 7 premiers jours. (2000 par jour).On pourra donc estimer que il n y avit que 2 adultes parmis les clients de cette reservation, car 7 * 2000 * 2 = 28000 


6. On conserve une réservation annulée avec le statut ANNULEE au lieu de la supprimer. Sinon, on perd son historique ainsi que les informations de paiement et d’annulation, comme l’acompte versé, la pénalité et le remboursement.
## Bogue le plus instructif

Symptôme : l'envoi du formulaire vers `POST /devis` affichait une erreur 500.
Cause : l'appel à `Disponibilite::estDisponible()` utilisait `$db`, `$idBungalow`, `$arrivee` et `$depart` sans les définir, et la classe n'était pas importée.
Correction : ouvrir la base dans la route, importer `Disponibilite` et transmettre les valeurs de `$saisie`.
Résultat : le contrôle de disponibilité peut alors compter les conflits pour le bungalow et les dates demandés.
Vérification : refaire un devis qui chevauche une réservation et confirmer que le refus « occupé » s'affiche.
