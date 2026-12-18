# Notes du binôme

**Binôme :** RAKOTOZAFY Bakonimpiaro et HASIKOLOINJANAHARY Edinah
**Groupe / classe :** Groupe B / INFO-P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |Mpiaro|Edinah|
| 2 |Mpiaro|Edinah|
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 |R1|Arrivée le 30 février 2027, une date qui n'existe pas|Refus « date invalide », et seul ce refus s'affiche (§ 2.4). Le format est contrôlé par expression régulière, puis l'existence de la date par checkdate|Requête curl avec arrivee=2027-02-30 (le champ date du navigateur l'empêche)|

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



## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
