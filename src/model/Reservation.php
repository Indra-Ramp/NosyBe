<?php

    namespace Bungalows\model;

use Bungalows\Dates;
use DateTimeImmutable;

    class Reservation extends BaseModel {
        private static int $MAX_NB_NUIT = 30;
        public function all() {
            return $this->query("SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id")->fetchAll();
        }

        public function validerDate(array $payload) {
            $arrivee = Dates::lire($payload['arrivee'] ?? '');
            $depart = Dates::lire($payload['depart'] ?? '');
            if($arrivee === null) {
                return "Date d'arrivee invalide";
            }
            if($depart === null) {
                return "Date de depart invalide";
            }
            if(Dates::ecartJours((new DateTimeImmutable())->format('Y-m-d'), $payload['arrivee']) < 0) {
                return "La date d'arrivee ne peut pas etre dans le passe";
            }
            if(Dates::ecartJours($payload['arrivee'], $payload['depart']) < 0) {
                return "La date de depart doit etre apres l'arrivee";
            }
            if(count(Dates::nuits($payload['arrivee'], $payload['depart'])) > Reservation::$MAX_NB_NUIT) {
                return "La duree du sejour ne doit pas depasser " . Reservation::$MAX_NB_NUIT . " nuits";
            } 
            return null;
        }

        public function validerCapacite(array $payload) {
            $nbAdulte = filter_var($payload['adultes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            $nbEnfant = filter_var($payload['enfants'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if($nbAdulte === false || $nbEnfant === false) {
                return "Entrez un entier valide pour le nombre d'enfants et adultes";
            }
            if($nbAdulte === 0) {
                return "Il doit y avoir au moins un adulte";
            }
            $total = ceil($nbAdulte + $nbEnfant / 2);
            $bungalow = new Bungalow();
            $bung = $bungalow->find($payload['id_bungalow']);
            $capacite = (int) $bung['capacite'];
            if($total > $capacite) {
                return "Le total des membres depassent la capacite du bungalow";
            }
            return null;
        }

        public function validerSejourMin(array $payload) {
            $nuits = Dates::nuits($payload['arrivee'], $payload['depart']);
            $sejour = new Sejour();
            $sejourMin = $sejour->getSejourMin($nuits);
            if(count($nuits) < $sejourMin) {
                return "Le nombre de nuits minimal est de " . $sejourMin . " pour cette date";
            }
            return null;
        }

        public function estDisponible(int $idBungalow, string $arrivee, string $depart, ?string $idReservation = null): bool {
            $sql = "SELECT COUNT(*) AS total FROM (
                    SELECT r.id FROM reservation r WHERE r.id_bungalow = :id_reservation
                                                    AND r.statut = 'CONFIRMEE'
                                                    AND r.arrivee < :depart_reservation
                                                    AND r.depart > :arrivee_reservation
                                                    AND (:ignorer_null IS NULL
                                                    OR r.id = :ignorer_id)

                    UNION ALL 
                    SELECT f.id FROM fermeture f WHERE f.id_bungalow = :id_fermeture
                                                AND f.debut < :depart_fermeture
                                                AND f.fin > :arrivee_fermeture 
                                                AND (:ignorer_null IS NULL
                                                OR f.id = :ignorer_id)) AS conflits";

            $resultat = $this->query($sql, [
                'id_reservation' => $idBungalow,
                'depart_reservation' => $depart,
                'arrivee_reservation' => $arrivee,

                'id_fermeture' => $idBungalow,
                'depart_fermeture' => $depart,
                'arrivee_fermeture' => $arrivee,
                'ignorer_id' => $idReservation
            ])->fetch();

            return (int) $resultat['total'] == 0;
        }
    }

?>