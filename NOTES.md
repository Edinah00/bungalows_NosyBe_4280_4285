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

Jours avant = `Dates::ecartJours(dateAnnulation, arrivee)` (négatif si l'arrivée est dépassée).
La saison se lit **uniquement sur la nuit d'arrivée** : haute saison si son coefficient vaut 150 (R14).

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| Palier 1 | 14 jours ou plus : **0 %** | 28 jours ou plus : **0 %** |
| Palier 2 | de 7 à 13 jours : **30 %** | de 14 à 27 jours : **30 %** |
| Palier 3 | de 2 à 6 jours : **70 %** | de 4 à 13 jours : **70 %** |
| Palier 4 | 0 ou 1 jour, ou arrivée dépassée : **100 %** | de 0 à 3 jours, ou arrivée dépassée : **100 %** |

**Refus (contrôlés avant tout calcul, dans cet ordre)** :
1. réservation inconnue ;
2. réservation déjà `ANNULEE` ;
3. date d'annulation égale ou postérieure au départ (séjour terminé).

**Montants (entiers, sans `float`)** :
- `pénalité = intdiv(net * pourcentage + 50, 100)`
- `remboursement = max(0, versé - pénalité)`
- `reste dû = max(0, pénalité - versé)`

**Cas de test** (date d'annulation = « date du jour » du formulaire) :

| Réservation | Date d'annulation | Jours | Pénalité | Remb. | Reste dû |
|---|---|---|---|---|---|
| Rakoto, net 456 000, versé 137 000 | 2026-12-27 | 14 | 0 | 137 000 | 0 |
| idem | 2027-01-03 | 7 | 136 800 | 200 | 0 |
| idem | 2027-01-05 | 5 | 319 200 | 0 | 182 200 |
| idem | 2027-01-09 | 1 | 456 000 | 0 | 319 000 |
| Vanille 10→15 août 2027, net 1 458 000, versé 438 000 | 2027-07-13 | 28 | 0 | 438 000 | 0 |
| idem | 2027-07-28 | 13 | 1 020 600 | 0 | 582 600 |
| idem | 2027-08-06 | 4 | 1 020 600 | 0 | 582 600 |
| idem | 2027-08-07 | 3 | 1 458 000 | 0 | 1 020 000 |
| Rakoto | 2027-01-14 | -4 | refus : séjour terminé | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee_existante < depart_demande` et `depart_existant > arrivee_demande`. Les comparaisons sont strictes : un départ le jour d’une arrivée ne crée pas de chevauchement.
2. La disponibilité doit accepter une arrivée le jour d un départ par ce que l occupation du bingalow est compté de nuit et non de jour entier.
Un exemple de la vie réelle : le sejour d un client se met fin aujourd hui , cela veut dire qu il ne va plus occupé le bungalow cette nuit. De ce fait, c est acceptable si un nouveau client occupe la même bungalow à partir d aujourd'hui car bungalow libre le soir.
3. Dans l’exemple C, la remise fidélité est applicable mais écartée au profit de la remise plus forte, tandis que dans l’exemple E, elle est inapplicable car le séjour comprend une nuit de haute saison.
4. Dans l'exemple F, la taxe est de 28 000 Ar pour 14 nuits car selon les règle de gestion, le taxes n est appliqué que durant les 7 premiers jours. (2000 par jour).On pourra donc estimer que il n y avit que 2 adultes parmis les clients de cette reservation, car 7 * 2000 * 2 = 28000 
5. Le 14 juillet est en saison moyenne : les seuils sont normaux. À 13 jours, on est dans la tranche de 7 à 13 jours, donc 30 %.
Le 15 juillet est en haute saison : les seuils sont doublés. À 13 jours, on est dans la tranche de 4 à 13 jours, donc 70 %.
La saison de la **nuit d'arrivée** change les seuils : en haute saison, la gérante est plus sévère, car elle revend plus difficilement le bungalow.
7. **Sans verrou** : le client 1 vérifie, c'est libre. Le client 2 vérifie en même temps, c'est libre aussi. Puis les deux insèrent : le bungalow est réservé deux fois.
**Avec `BEGIN IMMEDIATE`** : le client 1 bloque la base avant de vérifier. Le client 2 doit attendre. Quand le client 2 vérifie enfin, la réservation du client 1 est déjà là : il est refusé.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
