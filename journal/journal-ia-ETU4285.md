# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOZAFY Bakonimpiaro
**Numéro étudiant :** ETU4285
**Binôme avec :** HASIKOLOINJANAHARY Edinah (4280)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h00 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de ma première tâche : validation de la demande (R1, R3, R4, bungalow inexistant) | Gardée en partie | Parties non demandées par le TP écartées (vue, tests en terminal) | Comparaison avec l'énoncé (R1, R3, R4, § 2.4) | Aucun (pas de code) |
| 2 | 11h15 | Claude (Anthropic), Claude Sonnet 5.5 | Générer `src/Validation.php` simple et fonctionnel | gardée ou modifiée | Aucun | jeu d'essai du niveau 1 exécuté | `d11fbcf` |
| 3 | 11h20 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les grandes lignes du code de `Validation.php` pour mieux le comprendre | Gardée | Aucune : explication seulement |relecture du code ligne par ligne | Aucun (pas de code modifié) |
| 4 | 11h40 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer la signature de `controler` : paramètres typés, `?int` et type de retour `: array` | Gardée | Aucune : explication seulement | relecture de la signature dans `Validation.php` | Aucun (pas de code modifié) |
| 5 | 12h00 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de ma deuxième tâche : route `POST /devis` (squelette) | Gardée | Aucune : explication seulement | Comparaison avec le § 1.1, le § 3 et le § 2.4 de l'énoncé | Aucun (pas de code) |
| 6 | 12h15 | Claude (Anthropic), Claude Sonnet 5.5 | Générer la route `POST /devis`, la classe `src/Bungalow.php`, et expliquer les grandes lignes du code | Aucun (gardée ou modifiée) | Aucun | Aucun (page testée avec le formulaire et `curl`) | `4ec09b9` |
| 7 | 12h30 | Claude (Anthropic), Claude Sonnet 5.5 | Aider à répondre à la question 2 de `NOTES.md` (arrivée le jour d'un départ) et expliquer la condition de chevauchement `arrivée1 < départ2` et `arrivée2 < départ1`, ainsi que la requête `compterConflits` | Modifiée | Aucun : réponse reformulée avec mes mots | no fini | Aucun (pas de code) |
| 8 | 13h20 | Claude (Anthropic), Claude Sonnet 5.5 | Vérifier les cas suivant si ce sont vraiment des limites ou proposer des meilleurs cas limites pour le tableau de `NOTES.md` (niveau 1) | gardé | Aucun | Aucun (cas relancés chez moi avec la page et `curl`) | Aucun (commit de `NOTES.md`) |
| 9 | 13h35 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les étapes de fin de niveau (relecture croisée, étiquette `niveau-1`, `git push --tags`) et l'usage de la branche `dev` | Gardée | Aucune : explication seulement | Aucun (étiquette visible sur le dépôt en ligne) | Aucun (pas de code) |
| 10 | 13h40 | Claude (Anthropic), Claude Sonnet 5.5 | Choisir les signatures de `Tarif` à convenir avec Edinah, expliquer les attentes de la tâche 2.1, générer `src/Tarif.php` et expliquer les grandes lignes | gardée | Aucun | Aucun| `45a261f` |
| 11 | 14h00 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de la tâche 2.2 (séjour minimal, R7), générer `Tarif::sejourMinimal` et expliquer les grandes lignes | gardée  | Aucun | Aucun | `0abf4f9` |
| 12 | 14h13 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de la tâche 2.5 (route `POST /devis`, appel du séjour minimal), générer le code et le fusionner avec la version de `public/index.php` d'Edinah | gardée | Aucun | cas du séjour minimal et cumul avec « occupé » testés sur la page | `f4a44a0` |
| 13 | 15h30 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de la tâche 3.1 (table de décision de l'annulation, R13, R14) et proposer le contenu à mettre dans `NOTES.md` | Modifiée | Table adaptée au squelette existant de `NOTES.md` ; cas aux bornes gardés pour la phase de test (3.8) | Chiffres recalculés à la main (30 % de 456 000 = 136 800 ; 70 % = 319 200 ; 70 % de 1 458 000 = 1 020 600) | `a010b33` |
| 15 | 15h38 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de la tâche 3.2 (annulation, R13, R14), générer `src/Annulation.php` et expliquer les grandes lignes | gardée | Aucun | Test de `pourcentage` et `montants` aux bornes (14/13, 27 en haute saison) ; Rakoto : 136 800 de pénalité, 200 de remboursement | `f2fce2f` |
| 16 | 15h47 | Claude (Anthropic), Claude Sonnet 5.5 | Expliquer les attentes de la tâche 3.3 (route `POST /annuler/@id`), générer le code de la route et expliquer les grandes lignes (place dans `index.php`, zone à part pour éviter les conflits avec Edinah) | gardée ou modifiée | Aucun | Route testée avec la page et `curl` : Rakoto 2026-12-27 (0 / 137 000), 2027-01-03 (136 800 / 200), 2027-01-05 (319 200 / 0 / 182 200) ; déjà annulée : refus ; 2027-01-14 : refus séjour terminé | `5421fc7` |
## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : l'IA a annoncé que mon script de test afficherait 15 lignes `OK`, alors qu'il en affiche 16 (13 paliers et 3 refus). Je l'ai repéré en comptant les lignes obtenues dans mon terminal. Elle a aussi oublié d'abord le refus « date invalide » dans la table de décision, que j'ai ajouté ensuite car la classe `Annulation` le gère.
2. Une chose comprise grâce à elle : en annulation, la saison ne change que les seuils de jours (14/7/2 hors haute saison, 28/14/4 en haute saison), jamais les pourcentages (0, 30, 70, 100), et seule la nuit d'arrivée détermine la saison. J'ai aussi compris pourquoi on calcule en entiers avec `intdiv(net * pct + 50, 100)` au lieu d'utiliser des `float`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R13 et R14. Par exemple, une arrivée en haute saison annulée 27 jours avant paie 30 %, alors que le même délai hors haute saison ne coûte rien, parce que les seuils sont doublés. Remboursement = max(0, versé − pénalité) et reste dû = max(0, pénalité − versé).

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.