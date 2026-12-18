# Journal de bord individuel

**Nom et prénom :** RAOBELINA Nomenjanahary Elia 
**Numéro étudiant :** ETU004045
**Binôme avec :** RAMPARANY Indra(ETU004086)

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
| 1 | 18/12 11h21 | 0 | Separation en controller et modele | `c8811f1` | Page toujours fonctionnelle | RIEN |
| 2 | 18/12 11h33 | 1 | Creation de la fonction traitement de formulaire | `acb9911` | RIEN | RIEN |
| 3 | 18/12 12h02 | 1 | Controle des dates (R1) | `8ac0608` | arrivee = hier, depart <= arrivee, date vide | |
| 4 | 18/12 12h30 | 1 | Controle de nombres (R3 et R4 pour la necessite d'au moins un adulte) | `4b85534` | saisie correcte, 0 adulte, 5 personnes pour Ylang (3 places), 1 adulte + 2 enfants pour Ylang (accepte car 2 enfants -> une place) | |
| 5 | 18/12 12h38 | 1 | Nombre nuits limite (R4) | `39cf43f` | Un sejour + de 30 jours | |
| 6 | 18/12 12H52 | 1 | Assemblage du code + resolution de conflits | `3b78eee` | Actualisation de la page | |
| 7 | 18/12 13h37 | 1 | Correction de l'affichage d'erreur | `be43ace` | Rejouer un scenario faux | |
| 8 | 18/12 13h47 | 1 | Reponses aux questions non repondues | `d1e7b6a` | | |
| 9 | 18/12 14h25 | 2 | Creation des tables pour saison et sejour | `9b98484` | | |
| 10 | 18/12 14h53 | 2 | Validation du sejour minimal R7 | `f071ac5` | | | 
| 11 | 18/12 16h06 | 2 | Recuperation du pourcentage (R5) | `bc33473` | | |
| 12 | 18/12 16h20 | 3 | Reservation | `aad26a8` |  |  |
| 13 | 18/12 16H29 | 3 | Annulation | `78f163e` |  |  |
| 14 | 18/12 16h39 | 3 | Concurrence | `8928a58` | | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `cb86f2d` |
| 2 | `niveau-2` | `cb86f2d` |
| 3 | `niveau-3` | `37b5f50` |
