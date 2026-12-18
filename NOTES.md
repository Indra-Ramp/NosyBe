# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail
| Niveau | Personne A                                  | Personne B                        |
| ------ | ------------------------------------------- | --------------------------------- |
| 1      | Validation de la demande (R1, R3, R4)       | Disponibilité (R2)                |
| 2      | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3      | Annulation (R13, R14)                       | Réservation sûre (R9, R15)        |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
- `controllers/HomeController`: Le controleur de la page d'accueil
- `controllers/ReservationController`: Le controleur POST de la formulaire
- `model/BaseModel`: La classe de base des modeles avec des methodes partagees
- `model/Bungalow`: La classe d'acces a la table bungalow avec les validations
- `model/Reservation`: La classe d'acces a la table reservation avec les validations

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Decision prise | Comment verifie |
|---|---|---|---|---|
| 1 | R5-R6 | Une nuit du vendredi au debut d'une saison | Appliquer le coefficient de saison et celui du week-end | Verifier le prix de chaque nuit dans le detail du devis |
| 2 | R7 | Le sejour contient une nuit du 1er janvier | Exiger au moins 5 nuits | Comparer la duree du sejour au minimum renvoye par `Sejour` |
| 3 | R9-R10 | Le client a droit a une remise de fidelite et a une remise de longue duree | Ne pas cumuler les remises ; retenir la plus forte | Comparer les cas C, D et D2 dans `test_R8.php` |
| 4 | R11 | Le sejour depasse 7 nuits | Calculer la taxe sur 7 nuits maximum | Verifier le cas F : 2 adultes x 7 nuits x 2 000 Ar = 28 000 Ar |
| 5 | R12 | L'arrivee est dans moins de 7 jours | Exiger le net entier comme acompte | Verifier le cas G dans `test_R8.php` |
| 6 | R14 | Annulation 13 jours avant une arrivee en haute saison | Doubler les seuils ; appliquer une penalite de 70 % | Comparer les arrivees du 14 et du 15 juillet dans les cas d'annulation |

## Table de décision de l'annulation

La nuit d'arrivée seule détermine si les seuils haute saison sont appliqués.

| Palier | Jours hors haute saison | Jours en haute saison | Pourcentage de pénalité |
|---|---:|---:|---:|
| Annulation très anticipée | 14 ou plus | 28 ou plus | 0 % |
| Annulation anticipée | 7 à 13 | 14 à 27 | 30 % |
| Annulation tardive | 2 à 6 | 4 à 13 | 70 % |
| Annulation très tardive ou arrivée dépassée | 0 à 1 | 0 à 3 | 100 % |

Cas testés : Rakoto hors haute saison à 14, 7 et 5 jours; Vanille en haute saison à 28, 13, 4 et 3 jours.

## Réponses aux questions

1. arrivee_1 < depart_2 ET depart_1 > arrivee_2
2. Par exemple, si la fin de la reservation d'un bungalow est aujourd'hui, le bungalow est donc libere aujourd'hui. Des nouveaux membres peuvent entrer dans le bungalow des le moment ou les anciens membres partent. Donc la disponibilte accepte une arrivee le jour d'un depart.
3. En C, la remise de fidelite est applicable, mais elle est ecartee car la remise de longue duree est plus avantageuse. Selon R10, les remises ne se cumulent pas : on retient la plus forte. En E, la fidelite est non applicable selon R9, car le sejour inclut des nuits de haute saison. Il n’y a donc aucune remise de fidelite a comparer.
4. La taxe est de 2 000 Ar par adulte et par nuit, mais elle ne porte que sur les 7 premieres nuits (R11). Pour 2 adultes : 2 000 x 2 x 7 = 28 000 Ar.
5. Pour l'arrivee du 14 juillet, les seuils normaux s'appliquent : 13 jours avant correspond a la tranche de 7 a 13 jours, donc 30 %. Pour l'arrivee du 15 juillet, la nuit d'arrivee est en haute saison : les seuils sont doubles. A 13 jours, on est dans la tranche de 4 a 13 jours, donc la penalite est de 70 %.
6. Avec un DELETE, la gerante perdrait notamment l'historique de la reservation et les details de son annulation, comme la penalite et le remboursement. Un statut ANNULEE conserve ces informations tout en liberant le bungalow.
7. Sans transaction, deux clients peuvent tous les deux constater que le bungalow est disponible avant que l'un ou l'autre n'enregistre sa reservation :
Client A                    Client B
   |                            |
   | verifie : disponible       |
   |                            | verifie : disponible
   | enregistre la reservation  |
   |                            | enregistre aussi
   |                            |
   +-- Double reservation -----+

   BEGIN IMMEDIATE verrouille la base pour l'ecriture des le debut de la transaction. Le second client attend que le premier termine. Ensuite, il verifie la disponibilite et voit que le bungalow est deja reserve.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
