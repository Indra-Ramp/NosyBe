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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
