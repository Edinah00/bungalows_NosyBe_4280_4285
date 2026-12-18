# Répartition des tâches : TP Flight PHP « Bungalows de Nosy Be »

| | Personne A | Personne B |
|---|---|---|
| Nom | **mpiaro** | **Edinah** |
| Numéro | ETU4285 | ETU4280 |
| Dépôt | collaborateur (droit d'écriture) | a créé et initialisé le dépôt |
| Journaux | `journal/journal-ETU4285.md` et `journal/journal-ia-ETU4285.md` | `journal/journal-ETU4280.md` et `journal/journal-ia-ETU4280.md` |

mpiaro est responsable de la distribution des tâches.

## Principes

1. **Chacun touche au back ET au front à chaque niveau.** Le back, ce sont les classes de `src/` et les routes. Le front, c'est la vue `app/views/accueil.php` (affichage des refus, du devis, des boutons) et les captures.
2. **Structure à plat** : toutes les classes sont dans `src/` (namespace `Bungalows`), sans sous-dossier. Les routes restent courtes dans `public/index.php`.
3. **Un commit par tâche**, message court en français, poussé tout de suite (`git push`). Le hash (7 caractères) est noté dans **son propre** journal.
4. **Relecture croisée** à la fin de chaque niveau, avant l'étiquette `niveau-N`.
5. **Déclarer l'IA** dans son journal IA individuel dès qu'on l'utilise. Chacun doit pouvoir expliquer tout le code, y compris celui de l'autre.

---

## Niveau 1 : disponibilité et validation (R1 à R4)

| Tâche | Back | Front | Responsable |
|---|---|---|---|
| 1.1 | `src/Validation.php` : dates réelles, arrivée pas dans le passé, départ après l'arrivée (R1) ; 30 nuits max et au moins un adulte (R4) ; capacité (R3) ; bungalow inexistant refusé | Affichage de la liste des refus (`resultat['erreurs']`) ; champ « Date du jour (simulation) » bien transmis et réaffiché (`saisie`) | **A (mpiaro)** |
| 1.2 | `src/Disponibilite.php` : **une requête SQL** qui compte les conflits (paramètres liés, seulement `CONFIRMEE`, fermetures incluses, paramètre « réservation à ignorer ») | Affichage du message « demande acceptable » ou du refus « occupé » | **B (Edinah)** |
| 1.3 | Route `POST /devis` (squelette) : lit le formulaire, appelle `Validation` puis `Disponibilite` | | **A**, puis B branche l'appel à `Disponibilite` |
| 1.4 | Tableau des chevauchements à la main, **Question 1** | | **B** |
| 1.5 | **Question 2** (arrivée le jour d'un départ) | | **A** |
| 1.6 | Jeux d'essai du niveau 1 : A teste les 8 cas de validation, B teste les 7 cas de disponibilité, puis chacun refait le sien sur le code de l'autre | | A et B |

**Fin de niveau** : relecture croisée, étiquette `niveau-1`, `git push --tags`.

---

## Niveau 2 : tarification (R5 à R12)

**À convenir avant de commencer** : B a besoin du prix des nuits écrit par A. Fixez ensemble les signatures, par exemple (à adapter aux noms de `Dates.php`) :

```php
Tarif::coefSaison(string $nuit): int          // 100, 120 ou 150
Tarif::prixNuit(int $base, string $nuit): int // R5 + R6, arrondi entier
Tarif::estHauteSaison(string $nuit): bool
Tarif::sejourMinimal(array $nuits): int       // 1, 3 ou 5 (R7)
```

| Tâche | Back | Front | Responsable |
|---|---|---|---|
| 2.1 | Saisons (R5), majoration week-end vendredi/samedi (R6), prix d'une nuit sans `float` | Tableau `detail` : une ligne par nuit avec son prix | **A** |
| 2.2 | Séjour minimal (R7) : 5 nuits entre le 24 décembre et le 1er janvier, sinon 3 si haute saison, sinon 1 | Affichage du refus « séjour minimal » (cumulable avec « occupé ») | **A** |
| 2.3 | Remise de longue durée (R8), remise de fidélité avec comptage des séjours terminés en base (R9), choix de la plus forte (R10) | Ligne « remise (type et pourcentage) » dans `lignes` | **B** |
| 2.4 | Taxe de séjour sur 7 nuits max (R11), acompte arrondi au millier supérieur ou net entier si arrivée dans moins de 7 jours (R12) | Lignes net, taxe, total, acompte ; formatage des montants (espaces, « Ar ») | **B** |
| 2.5 | Complément de la route `POST /devis` : séjour minimal puis calcul du devis | | **A** appelle R7, **B** appelle le calcul |
| 2.6 | Jeux d'essai : A vérifie les prix des nuits et le séjour minimal ; B vérifie les exemples A à H ; chacun refait un exemple de l'autre | | A et B |
| 2.7 | **Question 3** (non cumulable / non applicable) | | **B** |
| 2.8 | **Question 4** (taxe de 28 000 Ar pour 14 nuits) | | **A** |

**Fin de niveau** : relecture croisée, étiquette `niveau-2`, `git push --tags`.

---

## Niveau 3 : annulation et réservation sûre (R9, R13 à R15)

| Tâche | Back | Front | Responsable |
|---|---|---|---|
| 3.1 | **Table de décision** dans `NOTES.md` : une ligne par palier, pour les deux saisons | | **A** |
| 3.2 | `src/Annulation.php` : pénalité, remboursement, reste dû (R13), seuils doublés si la **nuit d'arrivée** est de haute saison (R14), refus (inconnue, déjà annulée, départ atteint) | Bouton « Annuler » sur chaque réservation `CONFIRMEE` de la liste ; affichage du résultat dans `message` | **A** |
| 3.3 | Route `POST /annuler/@id` : suppression **logique** (statut `ANNULEE`, pénalité, remboursement, date d'annulation enregistrés) | | **A** |
| 3.4 | `src/Reservation.php` : `BEGIN IMMEDIATE`, contrôle de disponibilité, insertion du net, de la taxe et de l'acompte versé, `COMMIT`/`ROLLBACK` dans **tous** les cas (`try/finally`) | Bouton « Réserver » affiché quand `reservable` est vrai ; message de confirmation | **B** |
| 3.5 | Route `POST /reserver` : refait tous les contrôles et le devis, puis appelle `Reservation` | | **B** |
| 3.6 | Séjours terminés (R9) : un séjour annulé ou futur ne compte pas (vérifier que la requête filtre bien) | | **B** |
| 3.7 | `concurrence.php` : (a) sans verrou, la double réservation passe ; (b) avec `BEGIN IMMEDIATE`, la seconde est refusée | | **B** écrit, **A** relit et exécute |
| 3.8 | Jeux d'essai : A joue les tableaux d'annulation (basse et haute saison, cas de refus) ; B joue réserver deux fois, annuler puis recréer, séjours terminés | | A et B |
| 3.9 | **Question 5** (14 juillet contre 15 juillet) | | **A** |
| 3.10 | **Question 6** (pourquoi pas de `DELETE`) | | **B** |
| 3.11 | **Question 7** (séquence de double réservation) : B écrit le dessin de la séquence, A rédige l'explication de `BEGIN IMMEDIATE` | | A et B |

**Fin de niveau** : relecture croisée, étiquette `niveau-3`, `git push --tags`.

---

## Bonus (si le temps le permet)

| Tâche | Responsable |
|---|---|
| **Bonus A** : prochaine arrivée libre (méthode dans `src/` + affichage sur la page) | **A** |
| **Bonus B** : `bonus-declencheur.sql` (déclencheur `CHEVAUCHEMENT`) avec deux `INSERT` directs en démonstration, et la **question bonus** | **B** |

Chacun relit le bonus de l'autre.

---

## Livrables transversaux

| Livrable | Responsable |
|---|---|
| `NOTES.md` : répartition et architecture | **A** |
| `NOTES.md` : au moins 5 cas limites (exigence, cas, décision, comment vérifié) | **A** : 3 cas (R1, R7, R14) ; **B** : 2 cas (R2, R12), plus tous ceux qu'il veut ajouter |
| `NOTES.md` : un bogue instructif | **B** (chacun peut en ajouter un) |
| `NOTES.md` : réponses aux questions 1 à 7 | voir la colonne « Responsable » de chaque niveau |
| Captures : un refus et une annulation | **A** |
| Captures : un devis et une réservation | **B** |
| Journal de bord individuel (hash de chaque commit, relectures croisées, étiquettes) | chacun le sien |
| Journal IA individuel (déclaration et bilan personnel) | chacun le sien |
| Vérification finale : dépôt public ouvert en navigation privée, tout poussé, étiquettes présentes | **A** et **B** |

---

## Équilibre

| | A (mpiaro) | B (Edinah) |
|---|---|---|
| Niveau 1 | Validation + route (squelette) | Disponibilité SQL |
| Niveau 2 | Prix des nuits, saisons, séjour minimal | Remises, taxe, acompte |
| Niveau 3 | Annulation | Réservation sûre + concurrence |
| Bonus | Prochaine arrivée libre | Déclencheur SQL |
| Front | Refus, détail des nuits, bouton Annuler | Message de disponibilité, lignes du devis, bouton Réserver |

---

## Organisation Git conseillée

- Chacun travaille avec **son propre compte** et pousse après chaque commit.
- Les deux fichiers les plus touchés par les deux sont `public/index.php` et `app/views/accueil.php` : faites des petits commits, et faites `git pull` **avant** chaque `git push` pour éviter les conflits.
- Pour limiter les conflits, ajoutez chaque route et chaque bloc de la vue dans une zone à part, et ne reformatez pas le code de l'autre.
- Ordre de fin de niveau : `git pull` → relecture croisée → corrections → `git tag niveau-N` → `git push` puis `git push --tags`.

## Suivi (à cocher)

- [ ] Niveau 1 terminé, relu, étiquette `niveau-1` poussée
- [ ] Niveau 2 terminé, relu, étiquette `niveau-2` poussée
- [ ] Niveau 3 terminé, relu, étiquette `niveau-3` poussée
- [ ] `concurrence.php` fonctionne
- [ ] `NOTES.md` complet (5 cas limites, table de décision, questions 1 à 7, un bogue)
- [ ] Captures d'écran ajoutées
- [ ] Journaux de bord et journaux IA complétés par chacun
- [ ] Dépôt public vérifié en navigation privée
