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

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. arrivee_1 < depart_2 ET depart_1 > arrivee_2
2. Par exemple, si la fin de la reservation d'un bungalow est aujourd'hui, le bungalow est donc libere aujourd'hui. Des nouveaux membres peuvent entrer dans le bungalow des le moment ou les anciens membres partent. Donc la disponibilte accepte une arrivee le jour d'un depart.
3. En C, la remise de fidelite est applicable, mais elle est ecartee car la remise de longue duree est plus avantageuse. Selon R10, les remises ne se cumulent pas : on retient la plus forte. En E, la fidelite est non applicable selon R9, car le sejour inclut des nuits de haute saison. Il n’y a donc aucune remise de fidelite a comparer.
4. La taxe est de 2 000 Ar par adulte et par nuit, mais elle ne porte que sur les 7 premieres nuits (R11). Pour 2 adultes : 2 000 x 2 x 7 = 28 000 Ar.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
