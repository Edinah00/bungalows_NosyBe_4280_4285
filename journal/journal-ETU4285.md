# Journal de bord individuel

**Nom et prénom :** RAKOTOZAFY Bakonimpiaro
**Numéro étudiant :** ETU4285
**Binôme avec :** HASIKOLOINJANAHARY Edinah (4280)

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
| 1 | 18/12 11h00 | 1 | Validation de la demande : dates (R1), durée et adulte (R4), capacité (R3), bungalow inexistant | `d11fbcf` | Vanille 2/5 : refus capacité ; 30 février : date invalide ; 10 → 10 février : départ pas après l'arrivée ; 10 février → 13 mars : plus de 30 nuits | Date du jour passée en paramètre, pas de `date()` dans la règle |
| 2 | 18/12 11h40 | 1 | Route `POST /devis` (squelette) : lecture du formulaire, appel de `Validation`, ajout de `src/Bungalow.php` pour lire la capacité | `4ec09b9` |  Vanille 2/5 → refus capacité ; 30 février via `curl` → date invalide ; bungalow 99 → bungalow inexistant | Emplacement laissé à Edinah pour brancher `Disponibilite` |
| 3 | 18/12 12h30 | 2 | Saisons (R5) et prix d'une nuit avec majoration week-end (R6) : `Tarif::coefSaison`, `Tarif::estHauteSaison`, `Tarif::prixNuit` | `45a261f` |  jeudi 2027-02-04 → 180 000 ; vendredi 2027-02-05 → 216 000 ; vendredi 2027-07-16 → 324 000 ; exemples A (612 000) et B (1 332 000) | Saison testée sur les bornes (14 et 15 juillet, 5 et 6 janvier) ; montants en entiers, sans `float` |
| 4 | 18/12 13h40 | 2 | Séjour minimal (R7) : `Tarif::sejourMinimal` | `0abf4f9` |  24 → 27 décembre 2027 : minimum 5, refus ; 14 → 16 juillet 2027 : minimum 3, refus ; 20 → 23 décembre 2027 : minimum 3, accepté | Bornes de Noël testées (nuits du 23 et du 24 décembre, du 1er et du 2 janvier) ; « au moins une nuit » testé sur toutes les nuits |
| 5 | 18/12 14h13 | 2 | Route `POST /devis` : contrôle du séjour minimal (R7) avec `nuitsDuSejour` et `Tarif::sejourMinimal`, cumulable avec le refus « occupé » | `f4a44a0` | 24 → 27 décembre 2027 : refus « 5 nuits » ; 14 → 16 juillet 2027 : refus « 3 nuits » ; 20 → 23 décembre 2027 : acceptée | Le `return` de la version d'Edinah empêchait d'afficher les deux refus ensemble (§ 2.4) : refus d'indisponibilité ajouté à la liste `erreurs` |
| 6 | 18/12 15h30 | 3 | Table de décision de l'annulation dans `NOTES.md` : paliers hors haute saison et haute saison (R13, R14), refus, formules de montants, cas de test | `a010b33` | Chiffres recalculés à la main : 30 % de 456 000 = 136 800 ; 70 % = 319 200 ; 70 % de 1 458 000 = 1 020 600 ; 100 % de 456 000 − 137 000 = 319 000 | Seule la nuit d'arrivée détermine la saison ; les bornes 14/13, 7/6, 2/1 et 28/27, 14/13, 4/3 sont les cas à tester en 3.8 |
| 7 | 18/12 15h39 | 3 | `src/Annulation.php` : paliers selon la saison d'arrivée (R14), pénalité, remboursement et reste dû en entiers (R13), refus (inconnue, déjà annulée, date invalide, séjour terminé), annulation logique | `f2fce2f` | 14 jours : 0 % ; 13 jours : 30 % ; 27 jours en haute saison : 30 % ; Rakoto net 456 000 versé 137 000 : pénalité 136 800, remboursement 200, reste dû 0 | Seuils dans des constantes, parcourus du plus grand au plus petit ; `UPDATE ... WHERE statut = 'CONFIRMEE'` comme sécurité ; route à brancher en 3.3 |
| 8 | 18/12 15h50 | 3 | Route `POST /annuler/@id` : lecture de l'id et de la date du jour, appel de `Annulation::annuler`, message d'erreur ou de succès (pénalité, remboursement, reste dû), page réaffichée | `5421fc7` | Rakoto : 2026-12-27 → pénalité 0, remboursement 137 000 ; 2027-01-03 → 136 800 / 200 / 0 ; 2027-01-05 → 319 200 / 0 / 182 200 ; réservation déjà annulée : refus ; 2027-01-14 : refus séjour terminé | Route courte, règles dans `Annulation` ; route placée dans une zone à part, avant `Flight::start()`, pour éviter les conflits avec la route d'Edinah |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `1fd979e` | Relecture de `Disponibilite.php` : une seule requête SQL avec paramètres liés, bornes `<` et `>` correctes (départ et arrivée le même jour acceptés). | — |
| 2 | `0bcacd0` | Relecture des remises (`98993c9`) et de la taxe et de l'acompte (`0bcacd0`) : calcul en entiers, remise la plus forte retenue, taxe limitée à 7 nuits, acompte arrondi au millier supérieur. | — |
| 3 | `85311ba` | Relecture de la réservation transactionnelle (`7c3f350`) et de `concurrence.php` (`85311ba`) : `BEGIN IMMEDIATE` avant la vérification, `COMMIT` ou `ROLLBACK` dans tous les cas. | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |2be01d1|
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |