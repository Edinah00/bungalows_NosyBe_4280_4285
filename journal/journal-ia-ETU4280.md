# Journal d'usage de l'IA individuel


**Nom et prénom :** HASIKOLOINJANAHARY Edinah
**Numéro étudiant :** ETU4280
**Binôme avec :** RAKOTOZAFY Bakonimpiaro (ETU4285)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h09| Claude sonnet5.5|Impossible de rebaser sur de multiples branches|gardée|git config --unset-all branch.main.merge git branch --set-upstream-to=origin/main main git pull|Pull a marché|81f7e58|
| 2 |11h20|Codex| Generer une classe simple de Disponibilie.php |modifiée |Des requete bizarre en qq chose d'un peu plus simple|non verifié encore (attente route)|`1fd979e`|
| 3 |11h25 |Claude sonnet5.5|id <> :ignore ,je ne comprends pas ça|gardée| | |`1fd979e` |
| 4 |13h15|Codex| IL a aidé pour l'écriture de Remise.php et à traduire les règles R8 à R10 | gardér | |non verifié encore (attente route)|`98993c9`|
| 5 |13h39|Claude| tâche 2.4 : calcul de la taxe et de l’acompte L’IA a aidé à écrire `src/TaxeAcompte.php` selon R11–R12.|gardée ||non verifié encore (attente route)|`0bcacd0`|
| 6 |14h39|Claude sonnet5.5| Tâche 3.4 : réservation transactionnelle. Aide à Ecrire `Reservation.php` Le branchement à `/reserver` et les essais restent à faire. | gardée | |relecture|7c3f350|
| 7 |14h45|Codex| Est-ce que vous pouvez commentez pour que je puisse comprendre :  Aide à commenter `Reservation.php` et à expliquer `BEGIN IMMEDIATE`, le contrôle de disponibilité, `COMMIT` et `ROLLBACK`. Le branchement à `/reserver` et les essais restent à faire.|gardée| | |Relecture|7c3f350 |
| 8 |15h33|Codex| Est ce que vous pouvez creer :concurrence.php dans lequel il y aura deux script de connxion et des bases sqlite temporaire :sans verrou , les deux demmandes verifient que le sejour est bien libre avant d'inserer |gardée| | |Relecture|85311ba |
## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Code trop long et inutile
2. Une chose comprise grâce à elle : <> veut dire « différent de
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : 
R9 , Le remise est 5%  si le client est sejourné au moins 2 fois et 8 % si c'est à partir de 5e fois

## Déclaration

- [X] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
