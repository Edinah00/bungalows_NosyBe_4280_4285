# Journal de bord individuel


**Nom et prénom :** HASIKOLOINJANAHARY Edinah
**Numéro étudiant :** ETU4280
**Binôme avec :** RAKOTOZAFY Bakonimpiaro (ETU4285)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 |11h39|1|1.2, ajout Disponibilite.php(comptage conflit)|`1fd979e`|Séjour du 10 au 12 janvier, chevauche une réservation confirmée : 1 conflit, donc occupé.|Pas encore verifié , attente /devis de 1.3 de Mpiaro|
| 2 |12h32|1|Remplissage tableau de chevauchement à la main & réponse à la question 1 |`6356125` | | |
| 3 |13h39|2|Calcul des remises de durée et de fidélité (R8–R10) | `98993c9` | tout vérifié | tout est déjà ok |
| 4 |13h58|2|Calcul de la taxe de séjour et de l’acompte (R11–R12) | `0bcacd0` | Tout verifié | tout est déjà ok |
| 5 |14h40|2|Complément de /devis por les calculs de remise , taxe et sejour  | `8cc2bd5` |  vérifié | Tout a marché |
| 6 |14h46|2| Reponse question 3 | `05a810e` | ||
| 7 |15h08|3| Ajout de la réservation transactionnelle (BEGIN IMMEDIATE) | `7c3f350` |  vérifié | Branchement à la route /reserver et essai de double réservation à faire |
| 8 |15h19|3| Mis en place route POST/reserver  | `a5e3227` |  vérifié ||
| 9 |15h26|3| Verification que la requete filtre bien (sejour anuulé et future)  | `e86b981` |  vérifié dans remise.php |1 seul sejour  terminé est compté|
| 10 |15h26|3| Création concurrence.php  pour montrer les deux scenarios | `85311ba` | (a) sans verrou, la double réservation passe ; (b) avec `BEGIN IMMEDIATE`, la seconde est refusée  ||
| 11 |15h39|3| Reponse question 6 | `1491bdb` | ||

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `4ec09b9` | Relecture de `Validation.php` et de la route `/devis` : rien à signaler. | — |
| 2 | `f4a44a0` | Relecture de `Tarif.php` (saisons, week-end, séjour minimal, `45a261f` et `0abf4f9`) et de la route `/devis` : refus « séjour minimal » cumulable avec « occupé », calcul des nuits en entiers. | — |
| 3 | `5421fc7` | Relecture de `Annulation.php` (`f2fce2f`) et de la route `POST /annuler/@id` : seuils 14/7/2 et 28/14/4 selon la nuit d'arrivée, refus « séjour terminé » avec `>=`, montants en entiers. | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | 05a810e |
| 3 | `niveau-3` | |
