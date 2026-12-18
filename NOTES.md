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

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
