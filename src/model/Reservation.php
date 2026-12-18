<?php

    namespace Bungalows\model;

use Bungalows\Dates;
use DateTimeImmutable;

    class Reservation extends BaseModel {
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
            if(Dates::ecartJours(new DateTimeImmutable()->format('Y-m-d'), $payload['arrivee']) < 0) {
                return "La date d'arrivee ne peut pas etre dans le passe";
            }
            if(Dates::ecartJours($payload['arrivee'], $payload['depart']) < 0) {
                return "La date de depart doit etre apres l'arrivee";
            }
            return null;
        }
    }

?>