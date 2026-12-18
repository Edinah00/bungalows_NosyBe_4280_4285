# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee_existante < depart_demande` et `depart_existant > arrivee_demande`. Les comparaisons sont strictes : un départ le jour d’une arrivée ne crée pas de chevauchement.
2. La disponibilité doit accepter une arrivée le jour d un départ par ce que l occupation du bingalow est compté de nuit et non de jour entier.
Un exemple de la vie réelle : le sejour d un client se met fin aujourd hui , cela veut dire qu il ne va plus occupé le bungalow cette nuit. De ce fait, c est acceptable si un nouveau client occupe la même bungalow à partir d aujourd'hui car bungalow libre le soir.


## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
